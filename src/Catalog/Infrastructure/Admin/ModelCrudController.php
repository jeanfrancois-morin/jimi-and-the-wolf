<?php

declare(strict_types=1);

namespace App\Catalog\Infrastructure\Admin;

use App\Catalog\Application\Model\CreateModel;
use App\Catalog\Application\Model\DeleteModel;
use App\Catalog\Application\Model\PublishModel;
use App\Catalog\Application\Model\UnpublishModel;
use App\Catalog\Application\Model\UpdateModel;
use App\Catalog\Domain\Brand\Brand;
use App\Catalog\Domain\Editorial\TransitionNotAllowed;
use App\Catalog\Domain\Model\InstrumentType;
use App\Catalog\Domain\Model\InvalidProductionPeriod;
use App\Catalog\Domain\Model\Model;
use App\Catalog\Domain\Model\ModelHasAppearances;
use App\Catalog\Domain\Model\ModelId;
use App\Catalog\Domain\Model\ModelRepository;
use App\Catalog\Domain\Model\ProductionPeriod;
use App\Catalog\Domain\Model\UnknownInstrumentType;
use App\Catalog\Domain\Model\UnknownModelBrand;
use App\Identity\Domain\Permission;
use App\Shared\Application\Bus\CommandBus;
use Doctrine\ORM\QueryBuilder;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminRoute;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FieldCollection;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FilterCollection;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Context\AdminContext;
use EasyCorp\Bundle\EasyAdminBundle\Dto\EntityDto;
use EasyCorp\Bundle\EasyAdminBundle\Dto\SearchDto;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\Field;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use Psr\Clock\ClockInterface;
use Symfony\Component\Form\FormError;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Translation\TranslatableMessage;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * Models of the back-office (story 1.5), called "instruments" in the interface: list, create,
 * change the details, publish, unpublish, delete. The name only changes through RenameModel
 * (AD-10, story 1.12). The edit page is the record of the model: status, form, appearances.
 *
 * @extends CommandCrudController<Model>
 */
#[IsGranted(Permission::BACK_OFFICE)]
final class ModelCrudController extends CommandCrudController
{
    public function __construct(
        CommandBus $commandBus,
        TranslatorInterface $translator,
        private readonly ModelRepository $models,
        private readonly BrandNames $brandNames,
        private readonly ClockInterface $clock,
    ) {
        parent::__construct($commandBus, $translator);
    }

    public static function getEntityFqcn(): string
    {
        return Model::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('admin.model.label.singular')
            ->setEntityLabelInPlural('admin.model.label.plural')
            ->setPageTitle(Crud::PAGE_INDEX, 'admin.model.title.index')
            ->setPageTitle(Crud::PAGE_NEW, 'admin.model.title.new')
            // EasyAdmin prints page titles with |raw: the name is escaped here.
            ->setPageTitle(Crud::PAGE_EDIT, fn (Model $model): string => $this->translator->trans('admin.model.title.edit', [
                '%name%' => self::escape($this->fullName($model)),
            ]))
            ->overrideTemplate('crud/edit', 'admin/model/edit.html.twig')
            ->setSearchFields(['name'])
            ->showEntityActionsInlined();
    }

    public function configureActions(Actions $actions): Actions
    {
        $publish = Action::new('publish', 'admin.model.action.publish')
            ->linkToCrudAction('publish')
            ->renderAsForm()
            ->displayIf(static fn (Model $model): bool => !$model->isPublished());

        $unpublish = Action::new('unpublish', 'admin.model.action.unpublish')
            ->linkToCrudAction('unpublish')
            ->renderAsForm()
            ->displayIf(static fn (Model $model): bool => $model->isPublished());

        return $this->labelNewAction($actions)
            ->add(Crud::PAGE_INDEX, $publish)
            ->add(Crud::PAGE_INDEX, $unpublish)
            ->add(Crud::PAGE_EDIT, $publish)
            ->add(Crud::PAGE_EDIT, $unpublish)
            ->disable(Action::BATCH_DELETE, Action::DETAIL);
    }

    public function configureFields(string $pageName): iterable
    {
        if (Crud::PAGE_INDEX === $pageName) {
            // Explicit field classes: EasyAdmin replaces a generic Field by the class it guesses,
            // which drops formatValue(). The formatted values are printed as HTML: escaped here.
            yield TextField::new('name', 'admin.model.field.full_name')
                ->setSortable(false)
                ->setTemplatePath('admin/field/formatted.html.twig')
                ->formatValue(fn (mixed $value, Model $model): string => self::escape($this->fullName($model)));
            yield TextField::new('instrumentType', 'admin.model.field.instrument_type')
                ->setSortable(false)
                ->setTemplatePath('admin/field/formatted.html.twig')
                ->formatValue(fn (mixed $value, Model $model): string => self::escape($this->typeLabel($model->instrumentType())));
            yield IntegerField::new('productionStartYear', 'admin.model.field.production_period')
                ->setSortable(false)
                ->setTemplatePath('admin/field/formatted.html.twig')
                ->formatValue(fn (mixed $value, Model $model): string => self::escape($this->periodLabel($model->productionPeriod())));
            yield Field::new('editorialStatus', 'admin.model.field.status')
                ->setSortable(false)
                ->setTemplatePath('admin/field/editorial_status.html.twig');

            return;
        }

        if (Crud::PAGE_NEW === $pageName) {
            yield TextField::new('name', 'admin.model.field.name')
                ->setFormTypeOption('attr', ['maxlength' => Model::NAME_MAX_LENGTH])
                ->setHelp(new TranslatableMessage('admin.model.help.name', ['%max%' => Model::NAME_MAX_LENGTH]));
        }

        $brand = ChoiceField::new('brandId', 'admin.model.field.brand')
            ->setChoices($this->brandNames->choices())
            ->setFormTypeOption('choice_translation_domain', false)
            ->setFormTypeOption('placeholder', 'admin.model.placeholder.brand');

        yield Crud::PAGE_EDIT === $pageName ? $brand->setHelp('admin.model.help.brand') : $brand;

        yield ChoiceField::new('instrumentType', 'admin.model.field.instrument_type')
            ->setChoices($this->typeChoices())
            ->setFormTypeOption('choice_translation_domain', false)
            ->setFormTypeOption('placeholder', 'admin.model.placeholder.instrument_type');

        // No min nor max on the years: EasyAdmin would block the form with a red frame and no
        // message. The bounds are checked by ProductionPeriod, whose message shows under the field.
        $years = ['%first%' => ProductionPeriod::FIRST_YEAR, '%last%' => (int) $this->clock->now()->format('Y')];

        yield IntegerField::new('productionStartYear', 'admin.model.field.production_start_year')
            ->setHelp(new TranslatableMessage('admin.model.help.production_start_year', $years));

        yield IntegerField::new('productionEndYear', 'admin.model.field.production_end_year')
            ->setRequired(false)
            ->setHelp(new TranslatableMessage('admin.model.help.production_end_year', $years));

        yield TextEditorField::new('article', 'admin.model.field.article')
            ->setRequired(false)
            ->setHelp('admin.model.help.article')
            ->setTrixEditorConfig($this->richTextEditorConfig());
    }

    /**
     * Sorted by brand, then by name, both with the French collation of their column.
     *
     * @param EntityDto<Model> $entityDto
     */
    public function createIndexQueryBuilder(SearchDto $searchDto, EntityDto $entityDto, FieldCollection $fields, FilterCollection $filters): QueryBuilder
    {
        return parent::createIndexQueryBuilder($searchDto, $entityDto, $fields, $filters)
            ->leftJoin(Brand::class, 'brand', 'WITH', 'brand.id = entity.brandId')
            ->addOrderBy('brand.name', 'ASC')
            ->addOrderBy('entity.name', 'ASC')
            ->addOrderBy('entity.id', 'ASC');
    }

    /**
     * @param AdminContext<Model> $context
     */
    #[AdminRoute(path: '/{entityId}/publish', name: 'publish', options: ['methods' => ['POST']])]
    public function publish(AdminContext $context): RedirectResponse
    {
        return $this->runAction($context, new PublishModel($this->modelOf($context)->id()->toString()));
    }

    /**
     * @param AdminContext<Model> $context
     */
    #[AdminRoute(path: '/{entityId}/unpublish', name: 'unpublish', options: ['methods' => ['POST']])]
    public function unpublish(AdminContext $context): RedirectResponse
    {
        return $this->runAction($context, new UnpublishModel($this->modelOf($context)->id()->toString()));
    }

    protected function translationPrefix(): string
    {
        return 'admin.model';
    }

    protected function createCommandClass(): string
    {
        return CreateModel::class;
    }

    protected function createCommand(array $values): object
    {
        return new CreateModel(
            ModelId::generate()->toString(),
            self::text($values['brandId'] ?? null),
            self::text($values['name'] ?? null),
            self::text($values['instrumentType'] ?? null),
            self::year($values['productionStartYear'] ?? null),
            self::year($values['productionEndYear'] ?? null),
            self::text($values['article'] ?? null),
        );
    }

    protected function updateCommandFor(object $entity): object
    {
        $period = $entity->productionPeriod();

        return new UpdateModel(
            $entity->id()->toString(),
            $entity->brandId()->toString(),
            $entity->instrumentType()->value,
            $period->startYear(),
            $period->endYear(),
            $entity->article(),
        );
    }

    protected function updateCommand(object $entity, array $values): object
    {
        return new UpdateModel(
            $entity->id()->toString(),
            self::text($values['brandId'] ?? null),
            self::text($values['instrumentType'] ?? null),
            self::year($values['productionStartYear'] ?? null),
            self::year($values['productionEndYear'] ?? null),
            self::text($values['article'] ?? null),
        );
    }

    protected function deleteCommand(object $entity): object
    {
        return new DeleteModel($entity->id()->toString());
    }

    protected function createdEntity(object $command): object
    {
        if (!$command instanceof CreateModel) {
            throw new \LogicException(\sprintf('Unexpected command "%s".', $command::class));
        }

        return $this->models->get(ModelId::fromString($command->modelId));
    }

    /**
     * @param FormInterface<mixed> $form
     */
    protected function addCommandErrorToForm(FormInterface $form, \Throwable $exception): bool
    {
        [$field, $message] = match (true) {
            $exception instanceof UnknownModelBrand => ['brandId', $this->translator->trans('admin.model.error.brand_unknown')],
            $exception instanceof UnknownInstrumentType => ['instrumentType', $this->translator->trans('admin.model.error.instrument_type_unknown')],
            $exception instanceof InvalidProductionPeriod => $this->periodError($exception),
            default => [null, null],
        };

        if (null === $field || null === $message || !$form->has($field)) {
            return parent::addCommandErrorToForm($form, $exception);
        }

        $form->get($field)->addError(new FormError($message));

        return true;
    }

    protected function commandErrorMessage(\Throwable $exception): ?string
    {
        return match (true) {
            $exception instanceof ModelHasAppearances => $this->translator->trans('admin.model.error.has_appearances'),
            $exception instanceof TransitionNotAllowed => $this->translator->trans('admin.model.error.transition_not_allowed'),
            default => null,
        };
    }

    /**
     * @return array{string, string}
     */
    private function periodError(InvalidProductionPeriod $exception): array
    {
        $years = ['%first%' => ProductionPeriod::FIRST_YEAR, '%last%' => (int) $this->clock->now()->format('Y')];

        return match ($exception->getCode()) {
            InvalidProductionPeriod::MISSING_START => ['productionStartYear', $this->translator->trans('admin.model.error.production_start_missing')],
            InvalidProductionPeriod::START_OUT_OF_RANGE => ['productionStartYear', $this->translator->trans('admin.model.error.production_year_out_of_range', $years)],
            InvalidProductionPeriod::END_OUT_OF_RANGE => ['productionEndYear', $this->translator->trans('admin.model.error.production_year_out_of_range', $years)],
            default => ['productionEndYear', $this->translator->trans('admin.model.error.production_end_before_start')],
        };
    }

    /**
     * "Gibson Les Paul": the brand, then the name of the model.
     */
    private function fullName(Model $model): string
    {
        return trim($this->brandNames->nameOf($model->brandId()->toString()).' '.$model->name());
    }

    private function typeLabel(InstrumentType $type): string
    {
        return $this->translator->trans('catalog.instrument_type.'.$type->value);
    }

    /**
     * "depuis 1952", "1958–1960", or "1958" when it starts and ends the same year.
     */
    private function periodLabel(ProductionPeriod $period): string
    {
        $end = $period->endYear();

        return match (true) {
            null === $end => $this->translator->trans('catalog.production_period.since', ['%start%' => $period->startYear()]),
            $end === $period->startYear() => (string) $end,
            default => $this->translator->trans('catalog.production_period.range', ['%start%' => $period->startYear(), '%end%' => $end]),
        };
    }

    /**
     * @return array<string, string> translated label => slug, in the order of the reference list
     */
    private function typeChoices(): array
    {
        $choices = [];
        foreach (InstrumentType::cases() as $type) {
            $choices[$this->typeLabel($type)] = $type->value;
        }

        return $choices;
    }

    /**
     * @param AdminContext<Model> $context
     */
    private function modelOf(AdminContext $context): Model
    {
        $model = $context->getEntity()->getInstance();
        if (!$model instanceof Model) {
            throw $this->createNotFoundException();
        }

        return $model;
    }

    private static function escape(string $text): string
    {
        return htmlspecialchars($text, \ENT_QUOTES | \ENT_SUBSTITUTE | \ENT_HTML5, 'UTF-8');
    }

    private static function text(mixed $value): string
    {
        return \is_string($value) ? $value : '';
    }

    private static function year(mixed $value): ?int
    {
        return \is_int($value) ? $value : null;
    }
}
