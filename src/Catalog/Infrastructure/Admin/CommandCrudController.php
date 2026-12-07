<?php

declare(strict_types=1);

namespace App\Catalog\Infrastructure\Admin;

use App\Catalog\Domain\Naming\InvalidRecordName;
use App\Catalog\Domain\Naming\RecordName;
use App\Catalog\Infrastructure\Admin\Form\CommandDataMapper;
use App\Shared\Application\Bus\CommandBus;
use App\Shared\Application\Validation\InvalidInput;
use Doctrine\ORM\EntityManagerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Collection\FieldCollection;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Actions;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\KeyValueStore;
use EasyCorp\Bundle\EasyAdminBundle\Config\Option\EA;
use EasyCorp\Bundle\EasyAdminBundle\Context\AdminContext;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Dto\EntityDto;
use EasyCorp\Bundle\EasyAdminBundle\Event\AfterCrudActionEvent;
use EasyCorp\Bundle\EasyAdminBundle\Event\AfterEntityPersistedEvent;
use EasyCorp\Bundle\EasyAdminBundle\Event\BeforeCrudActionEvent;
use EasyCorp\Bundle\EasyAdminBundle\Exception\ForbiddenActionException;
use EasyCorp\Bundle\EasyAdminBundle\Exception\InsufficientEntityPermissionException;
use EasyCorp\Bundle\EasyAdminBundle\Factory\ActionFactory;
use EasyCorp\Bundle\EasyAdminBundle\Factory\FieldFactory;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGeneratorInterface;
use EasyCorp\Bundle\EasyAdminBundle\Security\Permission;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormError;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * Base of the back-office CRUD controllers: EasyAdmin is an adapter (AD-6).
 *
 * Index and edit read the entities. The "new" and "edit" forms are bound to a use case command
 * (CommandDataMapper); persistEntity(), updateEntity(), deleteEntity() and the custom actions
 * send their command on the command bus, and never persist() nor flush() themselves.
 *
 * EasyAdmin's new() stores the form data as the entity of the page, which refuses a command:
 * new() is rewritten here, with the same permission checks and crud action events. No entity
 * exists before the command runs, so BeforeEntityPersistedEvent is not dispatched;
 * AfterEntityPersistedEvent carries the created entity. Uploaded files are not processed
 * (the images come with story 1.10, through their own use case).
 *
 * A refused delete shows its reason and dispatches no AfterEntityDeletedEvent. A refused edit
 * whose reason the controller knows shows it under the field (the form is shown again with the
 * input) or as a flash message (back to the page, input lost), and dispatches no
 * AfterEntityUpdatedEvent; an unknown reason is rethrown.
 *
 * Attributes are not inherited: each concrete controller carries #[IsGranted(Permission::BACK_OFFICE)].
 *
 * @template TEntity of object
 *
 * @extends AbstractCrudController<TEntity>
 */
abstract class CommandCrudController extends AbstractCrudController
{
    /**
     * The submitted edit form: EasyAdmin hands updateEntity() the entity, not the form data.
     *
     * @var FormInterface<mixed>|null
     */
    private ?FormInterface $editForm = null;

    public function __construct(
        protected readonly CommandBus $commandBus,
        protected readonly TranslatorInterface $translator,
    ) {
    }

    /**
     * Prefix of the translation keys of the record ("admin.brand"): "{prefix}.error.name_empty"….
     */
    abstract protected function translationPrefix(): string;

    /**
     * The class of the command sent by the "new" form: the data_class of that form (AD-6).
     *
     * @return class-string
     */
    abstract protected function createCommandClass(): string;

    /**
     * The command sent by the "new" form, built from the submitted field values.
     *
     * @param array<string, mixed> $values
     */
    abstract protected function createCommand(array $values): object;

    /**
     * The command that prefills the "edit" form.
     *
     * @param TEntity $entity
     */
    abstract protected function updateCommandFor(object $entity): object;

    /**
     * The command sent by the "edit" form, built from the submitted field values.
     *
     * @param TEntity              $entity
     * @param array<string, mixed> $values
     */
    abstract protected function updateCommand(object $entity, array $values): object;

    /**
     * @param TEntity $entity
     */
    abstract protected function deleteCommand(object $entity): object;

    /**
     * The entity created by a "new" command, to redirect to it.
     *
     * @return TEntity
     */
    abstract protected function createdEntity(object $command): object;

    /**
     * The "new" button of the list says what it creates, as the dashboard shortcut does
     * ("Créer un morceau"), instead of EasyAdmin's "Créer Morceau".
     */
    protected function labelNewAction(Actions $actions): Actions
    {
        return $actions->update(Crud::PAGE_INDEX, Action::NEW, fn (Action $action): Action => $action->setLabel($this->translationPrefix().'.title.new'));
    }

    /**
     * Shows every reason of a refused command under its field: all the mistakes of a form at once
     * (InvalidInput), or the only one. False when one of them belongs to no field.
     *
     * @param FormInterface<mixed> $form
     */
    private function addCommandErrorsToForm(FormInterface $form, \Throwable $exception): bool
    {
        foreach ($exception instanceof InvalidInput ? $exception->reasons() : [$exception] as $reason) {
            if (!$this->addCommandErrorToForm($form, $reason)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Turns a refused command into a message under a field of the form, or returns false.
     * Knows the name of the record (RecordName); a controller adds its own fields.
     *
     * @param FormInterface<mixed> $form
     */
    protected function addCommandErrorToForm(FormInterface $form, \Throwable $exception): bool
    {
        $field = $this->recordNameField();
        if (!$exception instanceof InvalidRecordName || !$form->has($field)) {
            return false;
        }

        $prefix = $this->translationPrefix();
        $message = match ($exception->getCode()) {
            InvalidRecordName::EMPTY => $this->translator->trans($prefix.'.error.name_empty'),
            InvalidRecordName::TOO_LONG => $this->translator->trans($prefix.'.error.name_too_long', ['%max%' => RecordName::MAX_LENGTH]),
            InvalidRecordName::FORBIDDEN_CHARACTER => $this->translator->trans($prefix.'.error.name_forbidden_character'),
            default => $this->translator->trans($prefix.'.error.name_no_letter_or_digit'),
        };
        $form->get($field)->addError(new FormError($message));

        return true;
    }

    /**
     * The form field of the name of the record (RecordName): "name", or "title" for a song.
     */
    protected function recordNameField(): string
    {
        return 'name';
    }

    /**
     * Rich text (Trix) with two subheading levels, h2 and h3, whose buttons assets/admin.js adds
     * to the toolbar. The h1 stays out: the public page already has its own (the record name).
     *
     * @return array<string, mixed>
     */
    protected function richTextEditorConfig(): array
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
     * Turns a refused command into a translated flash message, or returns null.
     */
    protected function commandErrorMessage(\Throwable $exception): ?string
    {
        return null;
    }

    /**
     * The form posts no entity: it is built from the command.
     */
    public function createEntity(string $entityFqcn): ?object
    {
        return null;
    }

    /**
     * @param EntityDto<TEntity>    $entityDto
     * @param AdminContext<TEntity> $context
     *
     * @return FormBuilderInterface<mixed>
     */
    public function createNewFormBuilder(EntityDto $entityDto, KeyValueStore $formOptions, AdminContext $context): FormBuilderInterface
    {
        $formOptions->set('data_class', $this->createCommandClass());
        $formOptions->set('empty_data', null);

        $builder = parent::createNewFormBuilder($entityDto, $formOptions, $context);
        $builder->setDataMapper(new CommandDataMapper($this->createCommand(...)));

        return $builder;
    }

    /**
     * @param EntityDto<TEntity>    $entityDto
     * @param AdminContext<TEntity> $context
     *
     * @return FormBuilderInterface<mixed>
     */
    public function createEditFormBuilder(EntityDto $entityDto, KeyValueStore $formOptions, AdminContext $context): FormBuilderInterface
    {
        /** @var TEntity $entity */
        $entity = $entityDto->getInstance();
        $command = $this->updateCommandFor($entity);

        $formOptions->set('data_class', $command::class);
        $formOptions->set('empty_data', null);

        $builder = parent::createEditFormBuilder($entityDto, $formOptions, $context);
        $builder->setData($command);
        $builder->setDataMapper(new CommandDataMapper(fn (array $values): object => $this->updateCommand($entity, $values)));

        return $builder;
    }

    /**
     * @param EntityDto<TEntity>    $entityDto
     * @param AdminContext<TEntity> $context
     *
     * @return FormInterface<mixed>
     */
    public function createEditForm(EntityDto $entityDto, KeyValueStore $formOptions, AdminContext $context): FormInterface
    {
        return $this->editForm = parent::createEditForm($entityDto, $formOptions, $context);
    }

    /**
     * @param object $entityInstance the command built by the "new" form
     */
    public function persistEntity(EntityManagerInterface $entityManager, object $entityInstance): void
    {
        $this->commandBus->dispatch($entityInstance);
    }

    public function updateEntity(EntityManagerInterface $entityManager, object $entityInstance): void
    {
        $form = $this->editForm;
        $command = $form?->getData();
        if (null === $form || !\is_object($command)) {
            throw new \LogicException('The edit form was not submitted.');
        }

        try {
            $this->commandBus->dispatch($command);
        } catch (\Throwable $exception) {
            if ($this->addCommandErrorsToForm($form, $exception)) {
                throw new EditRefused($form, $exception);
            }

            throw new CommandRefused($this->commandErrorMessage($exception) ?? throw $exception, $exception);
        }
    }

    /**
     * EasyAdmin's edit(), except that a refused command shows the form again with its reason
     * under the field, or goes back to the page with a flash message.
     *
     * @param AdminContext<TEntity> $context
     */
    public function edit(AdminContext $context): KeyValueStore|Response
    {
        try {
            return parent::edit($context);
        } catch (CommandRefused $refused) {
            $this->addFlash('danger', $refused->getMessage());

            return $this->redirect($context->getRequest()->getUri());
        } catch (EditRefused $refused) {
            $responseParameters = $this->configureResponseParameters(KeyValueStore::new([
                'pageName' => Crud::PAGE_EDIT,
                'templateName' => 'crud/edit',
                'edit_form' => $refused->form,
                'entity' => $context->getEntity(),
            ]));

            $event = new AfterCrudActionEvent($context, $responseParameters);
            $this->container->get('event_dispatcher')->dispatch($event);
            if ($event->isPropagationStopped()) {
                return $event->getResponse();
            }

            return $responseParameters;
        }
    }

    /**
     * @param TEntity $entityInstance
     */
    public function deleteEntity(EntityManagerInterface $entityManager, object $entityInstance): void
    {
        try {
            $this->commandBus->dispatch($this->deleteCommand($entityInstance));
        } catch (\Throwable $exception) {
            throw new CommandRefused($this->commandErrorMessage($exception) ?? throw $exception, $exception);
        }
    }

    /**
     * EasyAdmin's delete(), except that a refused command goes back to the page with its reason.
     *
     * @param AdminContext<TEntity> $context
     */
    public function delete(AdminContext $context): KeyValueStore|Response
    {
        try {
            return parent::delete($context);
        } catch (CommandRefused $refused) {
            $this->addFlash('danger', $refused->getMessage());

            return $this->redirect($this->backUrl($context->getRequest()));
        }
    }

    /**
     * Same steps as EasyAdmin's new(), except that the form data is a command, not the entity.
     *
     * @param AdminContext<TEntity> $context
     */
    public function new(AdminContext $context): KeyValueStore|Response
    {
        $event = new BeforeCrudActionEvent($context);
        $this->container->get('event_dispatcher')->dispatch($event);
        if ($event->isPropagationStopped()) {
            return $event->getResponse();
        }

        $entityDto = $context->getEntity();
        if (!$this->isGranted(Permission::EA_EXECUTE_ACTION, ['action' => Action::NEW, 'entity' => null, 'entityFqcn' => $entityDto->getFqcn()])) {
            throw new ForbiddenActionException($context);
        }

        if (!$entityDto->isAccessible()) {
            throw new InsufficientEntityPermissionException($context);
        }

        $crud = $context->getCrud() ?? throw new \LogicException('No CRUD in the admin context.');
        $this->container->get(FieldFactory::class)->processFields($entityDto, new FieldCollection($this->configureFields(Crud::PAGE_NEW)), Crud::PAGE_NEW);
        $crud->setFieldAssets($this->getFieldAssets($entityDto->getFields() ?? new FieldCollection([])));
        $this->container->get(ActionFactory::class)->processEntityActions($entityDto, $crud->getActionsConfig());

        $newForm = $this->createNewForm($entityDto, $crud->getNewFormOptions(), $context);
        $newForm->handleRequest($context->getRequest());

        if ($newForm->isSubmitted() && $newForm->isValid()) {
            $command = $newForm->getData();
            if (!\is_object($command)) {
                throw new \LogicException('The "new" form gave no command.');
            }

            try {
                $this->persistEntity($this->entityManager($entityDto), $command);

                $created = $this->createdEntity($command);
                $entityDto->setInstance($created);

                $event = new AfterEntityPersistedEvent($created);
                $this->container->get('event_dispatcher')->dispatch($event);
                if ($event->isPropagationStopped()) {
                    return $event->getResponse();
                }

                return $this->getRedirectResponseAfterSave($context, Action::NEW);
            } catch (\Throwable $exception) {
                if (!$this->addCommandErrorsToForm($newForm, $exception)) {
                    throw $exception;
                }
            }
        }

        $responseParameters = $this->configureResponseParameters(KeyValueStore::new([
            'pageName' => Crud::PAGE_NEW,
            'templateName' => 'crud/new',
            'entity' => $entityDto,
            'new_form' => $newForm,
        ]));

        $event = new AfterCrudActionEvent($context, $responseParameters);
        $this->container->get('event_dispatcher')->dispatch($event);
        if ($event->isPropagationStopped()) {
            return $event->getResponse();
        }

        return $responseParameters;
    }

    /**
     * Runs the command of a custom action (publish, unpublish…), then goes back to the page it came from.
     *
     * POST only, and only from the back-office itself: EasyAdmin renders these actions as forms
     * without a CSRF token; the Lax session cookie and this origin check stand for it.
     *
     * @param AdminContext<TEntity> $context
     */
    protected function runAction(AdminContext $context, object $command): RedirectResponse
    {
        $request = $context->getRequest();
        if (!$request->isMethod(Request::METHOD_POST)) {
            throw new MethodNotAllowedHttpException([Request::METHOD_POST]);
        }

        if (!$this->comesFromThisSite($request)) {
            throw new AccessDeniedHttpException('The action was not posted from the back-office.');
        }

        $this->dispatchOrFlash($command);

        return $this->redirect($this->backUrl($request));
    }

    private function dispatchOrFlash(object $command): void
    {
        try {
            $this->commandBus->dispatch($command);
        } catch (\Throwable $exception) {
            $message = $this->commandErrorMessage($exception) ?? throw $exception;
            $this->addFlash('danger', $message);
        }
    }

    private function comesFromThisSite(Request $request): bool
    {
        $source = $request->headers->get('Origin') ?? $request->headers->get('Referer');
        if (null === $source || 'null' === $source) {
            return false;
        }

        $parts = parse_url($source);
        if (!\is_array($parts) || !isset($parts['scheme'], $parts['host'])) {
            return false;
        }

        $origin = strtolower($parts['scheme'].'://'.$parts['host']);
        $port = $parts['port'] ?? null;
        if (null !== $port && !(('http' === $parts['scheme'] && 80 === $port) || ('https' === $parts['scheme'] && 443 === $port))) {
            $origin .= ':'.$port;
        }

        return $origin === strtolower($request->getSchemeAndHttpHost());
    }

    private function backUrl(Request $request): string
    {
        $referer = $request->headers->get('Referer');
        if (null !== $referer && str_starts_with($referer, $request->getSchemeAndHttpHost().'/')) {
            return $referer;
        }

        return $this->container->get(AdminUrlGeneratorInterface::class)
            ->setController(static::class)
            ->setAction(Action::INDEX)
            ->unset(EA::ENTITY_ID)
            ->generateUrl();
    }

    /**
     * @param EntityDto<TEntity> $entityDto
     */
    private function entityManager(EntityDto $entityDto): EntityManagerInterface
    {
        $manager = $this->container->get('doctrine')->getManagerForClass($entityDto->getFqcn());
        if (!$manager instanceof EntityManagerInterface) {
            throw new \LogicException(\sprintf('No entity manager for "%s".', $entityDto->getFqcn()));
        }

        return $manager;
    }
}
