<?php

declare(strict_types=1);

namespace App\Catalog\Infrastructure\Admin;

use App\Identity\Domain\Permission;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Assets;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Config\UserMenu;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * Back-office dashboard. It lives in Catalog: its future links target the Catalog entities
 * (linkToCrud(Brand::class)), which Identity or Shared could not read.
 *
 * The "Create" block lists one shortcut per kind of record; each back-office story adds its own.
 */
#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
#[IsGranted(Permission::BACK_OFFICE)]
final class DashboardController extends AbstractDashboardController
{
    public function __construct(private readonly TranslatorInterface $translator)
    {
    }

    public function index(): Response
    {
        return $this->render('admin/dashboard.html.twig', [
            // Filled by the back-office stories (1.4 and later).
            'create_shortcuts' => [],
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

    public function configureAssets(): Assets
    {
        return Assets::new()->addAssetMapperEntry('admin');
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('admin.menu.dashboard', 'internal:home');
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
