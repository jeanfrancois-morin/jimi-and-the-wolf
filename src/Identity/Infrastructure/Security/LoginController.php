<?php

declare(strict_types=1);

namespace App\Identity\Infrastructure\Security;

use App\Identity\Domain\Permission;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Core\Exception\AuthenticationException;
use Symfony\Component\Security\Core\Exception\InvalidCsrfTokenException;
use Symfony\Component\Security\Core\Exception\TooManyLoginAttemptsAuthenticationException;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;
use Symfony\Component\Security\Http\Util\TargetPathTrait;

/**
 * Login page of the back-office: EasyAdmin's template, dressed with the design tokens.
 * The form is processed by the form_login authenticator of the firewall (AD-7).
 */
final class LoginController extends AbstractController
{
    use TargetPathTrait;

    private const string FIREWALL = 'main';

    #[Route('/admin/login', name: 'admin_login', methods: ['GET', 'POST'])]
    public function login(Request $request, AuthenticationUtils $authenticationUtils): Response
    {
        if ($this->isGranted(Permission::BACK_OFFICE)) {
            return $this->redirectToRoute('admin');
        }

        $error = $authenticationUtils->getLastAuthenticationError();

        return $this->render('admin/login.html.twig', [
            'last_username' => $authenticationUtils->getLastUsername(),
            'error_message' => null === $error ? null : self::errorMessage($error),
            'csrf_token_intention' => 'authenticate',
            // The page asked for before the login (saved by the firewall), else the dashboard.
            'target_path' => ($request->hasSession() ? $this->getTargetPath($request->getSession(), self::FIREWALL) : null)
                ?? $this->generateUrl('admin'),
            // Without it, EasyAdmin's template leaves the labels below untranslated.
            'translation_domain' => 'messages',
            'username_label' => 'admin.login.identifier',
            'password_label' => 'admin.login.password',
            'sign_in_label' => 'admin.login.submit',
        ]);
    }

    /**
     * Never called: the firewall intercepts this route (logout of config/packages/security.yaml).
     */
    #[Route('/admin/logout', name: 'admin_logout', methods: ['GET'])]
    public function logout(): never
    {
        throw new \LogicException('The firewall handles the logout.');
    }

    /**
     * @return array{key: string, parameters: array<string, int|string>}
     */
    private static function errorMessage(AuthenticationException $error): array
    {
        return match (true) {
            $error instanceof TooManyLoginAttemptsAuthenticationException => [
                'key' => 'security.login.too_many_attempts',
                'parameters' => ['%count%' => self::minutes($error)],
            ],
            $error instanceof InvalidCsrfTokenException => ['key' => 'security.login.invalid_csrf', 'parameters' => []],
            default => ['key' => 'security.login.invalid_credentials', 'parameters' => []],
        };
    }

    private static function minutes(TooManyLoginAttemptsAuthenticationException $error): int
    {
        $minutes = $error->getMessageData()['%count%'] ?? null;

        // Symfony rounds the remaining time, which can give 0 in the last seconds of the window.
        return \is_int($minutes) ? max(1, $minutes) : 15;
    }
}
