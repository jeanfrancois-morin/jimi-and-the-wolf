<?php

declare(strict_types=1);

namespace App\Catalog\Infrastructure\Admin;

use App\Identity\Domain\Permission;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Assets;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Config\UserMenu;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGeneratorInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * Back-office dashboard. It lives in Catalog: its links target the Catalog CRUD controllers,
 * which Identity or Shared could not read.
 *
 * The "Create" block lists one shortcut per kind of record; each back-office story adds its own.
 */
#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
#[IsGranted(Permission::BACK_OFFICE)]
final class DashboardController extends AbstractDashboardController
{
    public function __construct(
        private readonly TranslatorInterface $translator,
        private readonly AdminUrlGeneratorInterface $adminUrlGenerator,
    ) {
    }

    public function index(): Response
    {
        return $this->render('admin/dashboard.html.twig', [
            // One shortcut per kind of record, added by each back-office story.
            'create_shortcuts' => [
                [
                    'label' => 'admin.dashboard.create.brand',
                    'url' => $this->adminUrlGenerator->setController(BrandCrudController::class)->setAction(Action::NEW)->generateUrl(),
                ],
                [
                    'label' => 'admin.dashboard.create.model',
                    'url' => $this->adminUrlGenerator->setController(ModelCrudController::class)->setAction(Action::NEW)->generateUrl(),
                ],
                [
                    'label' => 'admin.dashboard.create.song',
                    'url' => $this->adminUrlGenerator->setController(SongCrudController::class)->setAction(Action::NEW)->generateUrl(),
                ],
                [
                    'label' => 'admin.dashboard.create.artist',
                    'url' => $this->adminUrlGenerator->setController(ArtistCrudController::class)->setAction(Action::NEW)->generateUrl(),
                ],
            ],
        ]);
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle($this->translator->trans('app.name'))
            ->setTranslationDomain('messages')
            // Light theme only (DESIGN.md).
            ->disableDarkMode();
    }

    /**
     * Defaults of every CRUD of the back-office: the form theme that says the meaning of the
     * asterisk and ties the help and the errors to their field (RGAA 11.10).
     */
    public function configureCrud(): Crud
    {
        return Crud::new()->addFormTheme('admin/form/theme.html.twig');
    }

    public function configureAssets(): Assets
    {
        return Assets::new()->addAssetMapperEntry('admin');
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('admin.menu.dashboard', 'internal:home');
        yield MenuItem::linkTo(ModelCrudController::class, 'admin.menu.models', 'internal:folder-open');
        yield MenuItem::linkTo(BrandCrudController::class, 'admin.menu.brands', 'internal:folder-open');
        yield MenuItem::linkTo(SongCrudController::class, 'admin.menu.songs', 'internal:folder-open');
        // One list for performers and musicians (AD-4): their roles come from songs and appearances.
        yield MenuItem::linkTo(ArtistCrudController::class, 'admin.menu.artists', 'internal:folder-open');
    }

    public function configureUserMenu(UserInterface $user): UserMenu
    {
        return UserMenu::new()
            ->displayUserName()
            ->displayUserAvatar()
            ->setName($user->getUserIdentifier())
            ->setAvatarUrl(null)
            ->setMenuItems([
                MenuItem::section(),
                MenuItem::linkToLogout('admin.menu.logout', 'internal:sign-out'),
            ]);
    }
}
