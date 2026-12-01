<?php

declare(strict_types=1);

namespace App\Catalog\Infrastructure\Admin;

use App\Catalog\Application\Brand\CreateBrand;
use App\Catalog\Application\Brand\DeleteBrand;
use App\Catalog\Application\Brand\PublishBrand;
use App\Catalog\Application\Brand\UnpublishBrand;
use App\Catalog\Application\Brand\UpdateBrand;
use App\Catalog\Domain\Brand\Brand;
use App\Catalog\Domain\Brand\BrandHasModels;
use App\Catalog\Domain\Brand\BrandId;
use App\Catalog\Domain\Brand\BrandRepository;
use App\Catalog\Domain\Brand\InvalidBrandName;
use App\Catalog\Domain\Editorial\TransitionNotAllowed;
use App\Identity\Domain\Permission;
use App\Shared\Application\Bus\CommandBus;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminRoute;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Context\AdminContext;
use EasyCorp\Bundle\EasyAdminBundle\Field\Field;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use Symfony\Component\Form\FormError;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * Brands of the back-office (story 1.4): list, create, change the presentation, publish,
 * unpublish, delete. The name only changes through RenameBrand (AD-10, story 1.12).
 *
 * @extends CommandCrudController<Brand>
 */
#[IsGranted(Permission::BACK_OFFICE)]
final class BrandCrudController extends CommandCrudController
{
    public function __construct(
        CommandBus $commandBus,
        TranslatorInterface $translator,
        private readonly BrandRepository $brands,
    ) {
        parent::__construct($commandBus, $translator);
    }

    public static function getEntityFqcn(): string
    {
        return Brand::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('admin.brand.label.singular')
            ->setEntityLabelInPlural('admin.brand.label.plural')
            ->setPageTitle(Crud::PAGE_INDEX, 'admin.brand.title.index')
            ->setPageTitle(Crud::PAGE_NEW, 'admin.brand.title.new')
            // EasyAdmin prints page titles with |raw: the name is escaped here.
            ->setPageTitle(Crud::PAGE_EDIT, fn (Brand $brand): string => $this->translator->trans('admin.brand.title.edit', [
                '%name%' => htmlspecialchars($brand->name(), \ENT_QUOTES | \ENT_SUBSTITUTE | \ENT_HTML5, 'UTF-8'),
            ]))
            ->setDefaultSort(['name' => 'ASC'])
            ->setSearchFields(['name'])
            ->showEntityActionsInlined();
    }

    public function configureActions(Actions $actions): Actions
    {
        $publish = Action::new('publish', 'admin.brand.action.publish')
            ->linkToCrudAction('publish')
            ->renderAsForm()
            ->displayIf(static fn (Brand $brand): bool => !$brand->isPublished());

        $unpublish = Action::new('unpublish', 'admin.brand.action.unpublish')
            ->linkToCrudAction('unpublish')
            ->renderAsForm()
            ->displayIf(static fn (Brand $brand): bool => $brand->isPublished());

        return $actions
            ->add(Crud::PAGE_INDEX, $publish)
            ->add(Crud::PAGE_INDEX, $unpublish)
            ->add(Crud::PAGE_EDIT, $publish)
            ->add(Crud::PAGE_EDIT, $unpublish)
            ->disable(Action::BATCH_DELETE, Action::DETAIL);
    }

    public function configureFields(string $pageName): iterable
    {
        if (Crud::PAGE_EDIT !== $pageName) {
            yield TextField::new('name', 'admin.brand.field.name')
                ->setFormTypeOption('attr', ['maxlength' => Brand::NAME_MAX_LENGTH]);
        }

        yield Field::new('editorialStatus', 'admin.brand.field.status')
            ->onlyOnIndex()
            ->setSortable(false)
            ->setTemplatePath('admin/field/editorial_status.html.twig');

        yield TextEditorField::new('presentation', 'admin.brand.field.presentation')
            ->onlyOnForms()
            ->setRequired(false)
            ->setHelp('admin.brand.help.presentation')
            ->setTrixEditorConfig($this->subheadingsConfig());
    }

    /**
     * Two subheading levels for Trix (h2, h3), whose buttons assets/admin.js adds to the
     * toolbar. The h1 stays out: the public page already has its own (the brand name).
     *
     * @return array<string, mixed>
     */
    private function subheadingsConfig(): array
    {
        $heading = static fn (string $tagName): array => ['tagName' => $tagName, 'terminal' => true, 'breakOnReturn' => true, 'group' => false];

        return [
            'blockAttributes' => ['heading2' => $heading('h2'), 'heading3' => $heading('h3')],
            'lang' => [
                'heading2' => $this->translator->trans('admin.rich_text.heading2'),
                'heading3' => $this->translator->trans('admin.rich_text.heading3'),
            ],
        ];
    }

    /**
     * @param AdminContext<Brand> $context
     */
    #[AdminRoute(path: '/{entityId}/publish', name: 'publish', options: ['methods' => ['POST']])]
    public function publish(AdminContext $context): RedirectResponse
    {
        return $this->runAction($context, new PublishBrand($this->brandOf($context)->id()->toString()));
    }

    /**
     * @param AdminContext<Brand> $context
     */
    #[AdminRoute(path: '/{entityId}/unpublish', name: 'unpublish', options: ['methods' => ['POST']])]
    public function unpublish(AdminContext $context): RedirectResponse
    {
        return $this->runAction($context, new UnpublishBrand($this->brandOf($context)->id()->toString()));
    }

    protected function createCommandClass(): string
    {
        return CreateBrand::class;
    }

    protected function createCommand(array $values): object
    {
        return new CreateBrand(
            BrandId::generate()->toString(),
            self::text($values['name'] ?? null),
            self::text($values['presentation'] ?? null),
        );
    }

    protected function updateCommandFor(object $entity): object
    {
        return new UpdateBrand($entity->id()->toString(), $entity->presentation());
    }

    protected function updateCommand(object $entity, array $values): object
    {
        return new UpdateBrand($entity->id()->toString(), self::text($values['presentation'] ?? null));
    }

    protected function deleteCommand(object $entity): object
    {
        return new DeleteBrand($entity->id()->toString());
    }

    protected function createdEntity(object $command): object
    {
        if (!$command instanceof CreateBrand) {
            throw new \LogicException(\sprintf('Unexpected command "%s".', $command::class));
        }

        return $this->brands->get(BrandId::fromString($command->brandId));
    }

    /**
     * @param FormInterface<mixed> $form
     */
    protected function addCommandErrorToForm(FormInterface $form, \Throwable $exception): bool
    {
        if (!$exception instanceof InvalidBrandName || !$form->has('name')) {
            return false;
        }

        $message = match ($exception->getCode()) {
            InvalidBrandName::EMPTY => $this->translator->trans('admin.brand.error.name_empty'),
            InvalidBrandName::TOO_LONG => $this->translator->trans('admin.brand.error.name_too_long', ['%max%' => Brand::NAME_MAX_LENGTH]),
            InvalidBrandName::FORBIDDEN_CHARACTER => $this->translator->trans('admin.brand.error.name_forbidden_character'),
            default => $this->translator->trans('admin.brand.error.name_no_letter_or_digit'),
        };
        $form->get('name')->addError(new FormError($message));

        return true;
    }

    protected function commandErrorMessage(\Throwable $exception): ?string
    {
        return match (true) {
            $exception instanceof BrandHasModels => $this->translator->trans('admin.brand.error.has_models'),
            $exception instanceof TransitionNotAllowed => $this->translator->trans('admin.brand.error.transition_not_allowed'),
            default => null,
        };
    }

    /**
     * @param AdminContext<Brand> $context
     */
    private function brandOf(AdminContext $context): Brand
    {
        $brand = $context->getEntity()->getInstance();
        if (!$brand instanceof Brand) {
            throw $this->createNotFoundException();
        }

        return $brand;
    }

    private static function text(mixed $value): string
    {
        return \is_string($value) ? $value : '';
    }
}
