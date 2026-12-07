<?php

declare(strict_types=1);

namespace App\Catalog\Infrastructure\Admin;

use App\Catalog\Application\Artist\CreateArtist;
use App\Catalog\Application\Artist\DeleteArtist;
use App\Catalog\Domain\Artist\Artist;
use App\Catalog\Domain\Artist\ArtistHasAppearances;
use App\Catalog\Domain\Artist\ArtistHasSongs;
use App\Catalog\Domain\Artist\ArtistId;
use App\Catalog\Domain\Artist\ArtistRepository;
use App\Identity\Domain\Permission;
use App\Shared\Application\Bus\CommandBus;
use Doctrine\ORM\QueryBuilder;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FieldCollection;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FilterCollection;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Dto\EntityDto;
use EasyCorp\Bundle\EasyAdminBundle\Dto\SearchDto;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Translation\TranslatableMessage;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * Artists of the back-office (story 1.6): one list for performers and musicians (AD-4), whose
 * roles come from their songs and appearances. List, create, delete: an artist has nothing but
 * its name, which only changes through RenameArtist (AD-10, story 1.12), so there is no edit page.
 *
 * @extends CommandCrudController<Artist>
 */
#[IsGranted(Permission::BACK_OFFICE)]
final class ArtistCrudController extends CommandCrudController
{
    public function __construct(
        CommandBus $commandBus,
        TranslatorInterface $translator,
        private readonly ArtistRepository $artists,
    ) {
        parent::__construct($commandBus, $translator);
    }

    public static function getEntityFqcn(): string
    {
        return Artist::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('admin.artist.label.singular')
            ->setEntityLabelInPlural('admin.artist.label.plural')
            ->setPageTitle(Crud::PAGE_INDEX, 'admin.artist.title.index')
            ->setPageTitle(Crud::PAGE_NEW, 'admin.artist.title.new')
            ->setSearchFields(['name'])
            ->showEntityActionsInlined();
    }

    public function configureActions(Actions $actions): Actions
    {
        return $this->labelNewAction($actions)->disable(Action::EDIT, Action::BATCH_DELETE, Action::DETAIL);
    }

    public function configureFields(string $pageName): iterable
    {
        yield TextField::new('name', 'admin.artist.field.name')
            ->setSortable(false)
            ->setFormTypeOption('attr', ['maxlength' => Artist::NAME_MAX_LENGTH])
            ->setHelp(new TranslatableMessage('admin.artist.help.name', ['%max%' => Artist::NAME_MAX_LENGTH]));
    }

    /**
     * Sorted by name with the French collation of its column, then by slug for namesakes.
     *
     * @param EntityDto<Artist> $entityDto
     */
    public function createIndexQueryBuilder(SearchDto $searchDto, EntityDto $entityDto, FieldCollection $fields, FilterCollection $filters): QueryBuilder
    {
        return parent::createIndexQueryBuilder($searchDto, $entityDto, $fields, $filters)
            ->addOrderBy('entity.name', 'ASC')
            ->addOrderBy('entity.slug', 'ASC');
    }

    protected function translationPrefix(): string
    {
        return 'admin.artist';
    }

    protected function createCommandClass(): string
    {
        return CreateArtist::class;
    }

    protected function createCommand(array $values): object
    {
        return new CreateArtist(
            ArtistId::generate()->toString(),
            \is_string($values['name'] ?? null) ? $values['name'] : '',
        );
    }

    protected function updateCommandFor(object $entity): object
    {
        throw new \LogicException('An artist has no edit page: its name only changes through RenameArtist (story 1.12).');
    }

    protected function updateCommand(object $entity, array $values): object
    {
        throw new \LogicException('An artist has no edit page: its name only changes through RenameArtist (story 1.12).');
    }

    protected function deleteCommand(object $entity): object
    {
        return new DeleteArtist($entity->id()->toString());
    }

    protected function createdEntity(object $command): object
    {
        if (!$command instanceof CreateArtist) {
            throw new \LogicException(\sprintf('Unexpected command "%s".', $command::class));
        }

        return $this->artists->get(ArtistId::fromString($command->artistId));
    }

    protected function commandErrorMessage(\Throwable $exception): ?string
    {
        return match (true) {
            $exception instanceof ArtistHasAppearances => $this->translator->trans('admin.artist.error.has_appearances'),
            $exception instanceof ArtistHasSongs => $this->translator->trans('admin.artist.error.has_songs'),
            default => null,
        };
    }
}
