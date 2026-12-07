<?php

declare(strict_types=1);

namespace App\Catalog\Infrastructure\Admin;

use App\Catalog\Application\Song\CreateSong;
use App\Catalog\Application\Song\DeleteSong;
use App\Catalog\Application\Song\UpdateSong;
use App\Catalog\Domain\Naming\InvalidRecordName;
use App\Catalog\Domain\Naming\RecordName;
use App\Catalog\Domain\Song\InvalidSongAlbum;
use App\Catalog\Domain\Song\InvalidSongYear;
use App\Catalog\Domain\Song\Song;
use App\Catalog\Domain\Song\SongHasAppearances;
use App\Catalog\Domain\Song\SongId;
use App\Catalog\Domain\Song\SongRepository;
use App\Catalog\Domain\Song\SongYear;
use App\Catalog\Domain\Song\UnknownSongPerformer;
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
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use Psr\Clock\ClockInterface;
use Symfony\Component\Form\FormError;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Translation\TranslatableMessage;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * Songs of the back-office (story 1.6): list, create, change the performer, the year and the
 * album, delete. The title only changes through RenameSong (AD-10, story 1.12).
 *
 * @extends CommandCrudController<Song>
 */
#[IsGranted(Permission::BACK_OFFICE)]
final class SongCrudController extends CommandCrudController
{
    public function __construct(
        CommandBus $commandBus,
        TranslatorInterface $translator,
        private readonly SongRepository $songs,
        private readonly ArtistNames $artistNames,
        private readonly ClockInterface $clock,
    ) {
        parent::__construct($commandBus, $translator);
    }

    public static function getEntityFqcn(): string
    {
        return Song::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('admin.song.label.singular')
            ->setEntityLabelInPlural('admin.song.label.plural')
            ->setPageTitle(Crud::PAGE_INDEX, 'admin.song.title.index')
            ->setPageTitle(Crud::PAGE_NEW, 'admin.song.title.new')
            // EasyAdmin prints page titles with |raw: the title is escaped here.
            ->setPageTitle(Crud::PAGE_EDIT, fn (Song $song): string => $this->translator->trans('admin.song.title.edit', [
                '%title%' => self::escape($song->title()),
            ]))
            ->setSearchFields(['title', 'album'])
            ->showEntityActionsInlined();
    }

    public function configureActions(Actions $actions): Actions
    {
        return $this->labelNewAction($actions)->disable(Action::BATCH_DELETE, Action::DETAIL);
    }

    public function configureFields(string $pageName): iterable
    {
        if (Crud::PAGE_INDEX === $pageName) {
            // Explicit field classes: EasyAdmin replaces a generic Field by the class it guesses,
            // which drops formatValue(). The formatted values are printed as HTML: escaped here.
            yield TextField::new('title', 'admin.song.field.title')
                ->setSortable(false);
            yield TextField::new('performerId', 'admin.song.field.performer')
                ->setSortable(false)
                ->setTemplatePath('admin/field/formatted.html.twig')
                ->formatValue(fn (mixed $value, Song $song): string => self::escape($this->artistNames->nameOf($song->performerId()->toString())));
            yield IntegerField::new('year', 'admin.song.field.year')
                ->setSortable(false)
                ->setTemplatePath('admin/field/formatted.html.twig')
                ->formatValue(static fn (mixed $value, Song $song): string => (string) $song->year());
            yield TextField::new('album', 'admin.song.field.album')
                ->setSortable(false)
                ->setTemplatePath('admin/field/formatted.html.twig')
                ->formatValue(static fn (mixed $value, Song $song): string => self::escape($song->album() ?? ''));

            return;
        }

        if (Crud::PAGE_NEW === $pageName) {
            yield TextField::new('title', 'admin.song.field.title')
                ->setFormTypeOption('attr', ['maxlength' => Song::TITLE_MAX_LENGTH])
                ->setHelp(new TranslatableMessage('admin.song.help.title', ['%max%' => Song::TITLE_MAX_LENGTH]));
        }

        $performer = ChoiceField::new('performerId', 'admin.song.field.performer')
            ->setChoices($this->artistNames->choices())
            ->setFormTypeOption('choice_translation_domain', false)
            ->setFormTypeOption('placeholder', 'admin.song.placeholder.performer');

        yield Crud::PAGE_EDIT === $pageName ? $performer->setHelp('admin.song.help.performer') : $performer;

        yield IntegerField::new('year', 'admin.song.field.year')
            // No min nor max: EasyAdmin would block the form with a red frame and no message.
            // The bounds are checked by SongYear, whose message shows under the field.
            ->setRequired(false)
            ->setHelp(new TranslatableMessage('admin.song.help.year', ['%first%' => SongYear::FIRST_YEAR, '%last%' => $this->currentYear()]));

        yield TextField::new('album', 'admin.song.field.album')
            ->setRequired(false)
            ->setFormTypeOption('attr', ['maxlength' => Song::ALBUM_MAX_LENGTH])
            ->setHelp(new TranslatableMessage('admin.song.help.album', ['%max%' => Song::ALBUM_MAX_LENGTH]));
    }

    /**
     * Sorted by title with the French collation of its column, then by slug.
     *
     * @param EntityDto<Song> $entityDto
     */
    public function createIndexQueryBuilder(SearchDto $searchDto, EntityDto $entityDto, FieldCollection $fields, FilterCollection $filters): QueryBuilder
    {
        return parent::createIndexQueryBuilder($searchDto, $entityDto, $fields, $filters)
            ->addOrderBy('entity.title', 'ASC')
            ->addOrderBy('entity.slug', 'ASC');
    }

    protected function translationPrefix(): string
    {
        return 'admin.song';
    }

    protected function recordNameField(): string
    {
        return 'title';
    }

    protected function createCommandClass(): string
    {
        return CreateSong::class;
    }

    protected function createCommand(array $values): object
    {
        return new CreateSong(
            SongId::generate()->toString(),
            self::text($values['title'] ?? null),
            self::text($values['performerId'] ?? null),
            self::year($values['year'] ?? null),
            self::optionalText($values['album'] ?? null),
        );
    }

    protected function updateCommandFor(object $entity): object
    {
        return new UpdateSong($entity->id()->toString(), $entity->performerId()->toString(), $entity->year(), $entity->album());
    }

    protected function updateCommand(object $entity, array $values): object
    {
        return new UpdateSong(
            $entity->id()->toString(),
            self::text($values['performerId'] ?? null),
            self::year($values['year'] ?? null),
            self::optionalText($values['album'] ?? null),
        );
    }

    protected function deleteCommand(object $entity): object
    {
        return new DeleteSong($entity->id()->toString());
    }

    protected function createdEntity(object $command): object
    {
        if (!$command instanceof CreateSong) {
            throw new \LogicException(\sprintf('Unexpected command "%s".', $command::class));
        }

        return $this->songs->get(SongId::fromString($command->songId));
    }

    /**
     * @param FormInterface<mixed> $form
     */
    protected function addCommandErrorToForm(FormInterface $form, \Throwable $exception): bool
    {
        [$field, $message] = match (true) {
            $exception instanceof UnknownSongPerformer => ['performerId', $this->translator->trans('admin.song.error.performer_unknown')],
            $exception instanceof InvalidSongYear => ['year', $this->translator->trans('admin.song.error.year_out_of_range', [
                '%first%' => SongYear::FIRST_YEAR,
                '%last%' => $this->currentYear(),
            ])],
            $exception instanceof InvalidSongAlbum => ['album', $this->albumError($exception)],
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
        return $exception instanceof SongHasAppearances ? $this->translator->trans('admin.song.error.has_appearances') : null;
    }

    private function albumError(InvalidSongAlbum $exception): string
    {
        return match ($exception->getCode()) {
            InvalidRecordName::TOO_LONG => $this->translator->trans('admin.song.error.album_too_long', ['%max%' => RecordName::MAX_LENGTH]),
            InvalidRecordName::FORBIDDEN_CHARACTER => $this->translator->trans('admin.song.error.album_forbidden_character'),
            default => $this->translator->trans('admin.song.error.album_no_letter_or_digit'),
        };
    }

    private function currentYear(): int
    {
        return (int) $this->clock->now()->format('Y');
    }

    private static function escape(string $text): string
    {
        return htmlspecialchars($text, \ENT_QUOTES | \ENT_SUBSTITUTE | \ENT_HTML5, 'UTF-8');
    }

    private static function text(mixed $value): string
    {
        return \is_string($value) ? $value : '';
    }

    private static function optionalText(mixed $value): ?string
    {
        return \is_string($value) ? $value : null;
    }

    private static function year(mixed $value): ?int
    {
        return \is_int($value) ? $value : null;
    }
}
