<?php

declare(strict_types=1);

namespace App\Tests\Functional\Identity;

use App\Catalog\Infrastructure\Admin\DashboardController;
use App\Identity\Application\CreateAuthor;
use App\Identity\Domain\UserId;
use App\Identity\Infrastructure\Security\BackOfficeVoter;
use App\Identity\Infrastructure\Security\LoginController;
use App\Identity\Infrastructure\Security\LoginRateLimiter;
use App\Identity\Infrastructure\Security\UserProvider;
use App\Shared\Application\Bus\CommandBus;
use Doctrine\DBAL\Connection;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use Psr\Cache\CacheItemPoolInterface;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * Firewall, login, dashboard and login throttling of the back-office (story 1.3, AD-7).
 */
#[CoversClass(LoginController::class)]
#[CoversClass(LoginRateLimiter::class)]
#[CoversClass(UserProvider::class)]
#[CoversClass(BackOfficeVoter::class)]
#[CoversClass(DashboardController::class)]
final class BackOfficeAccessTest extends WebTestCase
{
    private const string IDENTIFIER = 'jef';
    private const string PASSWORD = 'correct horse battery';

    private KernelBrowser $client;

    protected function setUp(): void
    {
        $this->client = self::createClient();

        $container = self::getContainer();
        $container->get(Connection::class)->executeStatement('TRUNCATE app_user');
        // Public alias of the test environment only (config/services.yaml), unknown to the dev container read by PHPStan.
        $throttling = $container->get('test.cache.login_throttling'); // @phpstan-ignore symfonyContainer.serviceNotFound
        self::assertInstanceOf(CacheItemPoolInterface::class, $throttling);
        $throttling->clear();

        $container->get(CommandBus::class)->dispatch(
            new CreateAuthor(UserId::generate()->toString(), self::IDENTIFIER, self::PASSWORD),
        );
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function protectedPaths(): iterable
    {
        yield 'dashboard' => ['/admin'];
        yield 'another back-office page' => ['/admin/_ea_ui_kit'];
        yield 'preview' => ['/apercu/instrument/stratocaster'];
    }

    #[DataProvider('protectedPaths')]
    public function testAnAnonymousVisitorIsSentToTheLoginPage(string $path): void
    {
        $this->client->request('GET', $path);

        self::assertResponseRedirects('/admin/login');
    }

    public function testTheLoginPageIsDressedWithTheDesignTokens(): void
    {
        $crawler = $this->client->request('GET', '/admin/login');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', 'Connexion au back-office');
        self::assertSelectorExists('input[name="_username"]');
        self::assertSelectorExists('input[name="_password"]');
        self::assertStringContainsString('/assets/styles/tokens-', (string) $this->client->getResponse()->getContent());

        // The stylesheets of the tokens and of the theme are served.
        foreach (['tokens' => '--jw-color-primary:', 'admin' => 'var(--jw-color-primary)'] as $name => $expected) {
            $href = $crawler->filter(\sprintf('link[rel="stylesheet"][href*="/assets/styles/%s-"]', $name))->attr('href');
            self::assertNotNull($href, $name);
            $this->client->request('GET', $href);
            self::assertResponseIsSuccessful();
            self::assertStringContainsString($expected, (string) $this->client->getInternalResponse()->getContent());
        }
    }

    public function testAnAuthorSignsInAndSeesTheDashboard(): void
    {
        $this->signIn(self::IDENTIFIER, self::PASSWORD);

        self::assertResponseRedirects('/admin');

        $this->client->followRedirect();
        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('.admin-shortcuts', 'Créer');
        self::assertSelectorTextContains('.admin-shortcuts', 'Créer une marque');
        self::assertStringContainsString('/assets/styles/admin-', (string) $this->client->getResponse()->getContent());
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function lists(): iterable
    {
        yield 'instruments' => ['/admin/model', 'Créer un instrument'];
        yield 'marques' => ['/admin/brand', 'Créer une marque'];
        yield 'morceaux' => ['/admin/song', 'Créer un morceau'];
        yield 'artistes' => ['/admin/artist', 'Créer un artiste'];
    }

    #[DataProvider('lists')]
    public function testTheNewButtonOfAListSaysWhatItCreates(string $path, string $label): void
    {
        $this->signIn(self::IDENTIFIER, self::PASSWORD);
        $this->client->request('GET', $path);

        self::assertResponseIsSuccessful();
        self::assertSelectorTextSame('.global-actions .action-new', $label);
    }

    public function testTheIdentifierIsCaseInsensitive(): void
    {
        $this->signIn('JEF', self::PASSWORD);

        self::assertResponseRedirects('/admin');
    }

    public function testAWrongPasswordIsRefused(): void
    {
        $this->signIn(self::IDENTIFIER, 'wrong password!');

        self::assertResponseRedirects('/admin/login');
        $this->client->followRedirect();
        self::assertSelectorTextContains('.alert-danger', 'Identifiant ou mot de passe incorrect.');
    }

    public function testFiveFailuresFromOneIpBlockTheSixthAttemptEvenWithTheRightPassword(): void
    {
        for ($attempt = 1; $attempt <= 5; ++$attempt) {
            // A different identifier each time: only the IP counter can block.
            $this->signIn('nobody'.$attempt, 'wrong password!', '10.0.0.1');
        }

        $this->signIn(self::IDENTIFIER, self::PASSWORD, '10.0.0.1');

        $this->assertThrottled();
    }

    public function testFiveFailuresOnOneIdentifierBlockItFromAnyIp(): void
    {
        for ($attempt = 1; $attempt <= 5; ++$attempt) {
            // A different IP each time: only the identifier counter can block.
            $this->signIn(self::IDENTIFIER, 'wrong password!', '10.0.1.'.$attempt);
        }

        $this->signIn(strtoupper(self::IDENTIFIER), self::PASSWORD, '10.0.2.1');

        $this->assertThrottled();
    }

    public function testASignedInAuthorIsSentFromTheLoginPageToTheDashboard(): void
    {
        $this->signIn(self::IDENTIFIER, self::PASSWORD);
        $this->client->request('GET', '/admin/login');

        self::assertResponseRedirects('/admin');
    }

    public function testAnAuthorSignsOutThroughTheLinkThatCarriesTheCsrfToken(): void
    {
        $this->signIn(self::IDENTIFIER, self::PASSWORD);
        $crawler = $this->client->followRedirect();

        // Without its token, the logout URL signs nobody out.
        $this->client->request('GET', '/admin/logout');
        $this->client->request('GET', '/admin');
        self::assertResponseIsSuccessful();

        $link = $crawler->filter('a[href*="/admin/logout"]')->link();
        self::assertStringContainsString('_csrf_token=', $link->getUri());
        $this->client->click($link);
        self::assertResponseRedirects('/admin/login');

        $this->client->request('GET', '/admin');
        self::assertResponseRedirects('/admin/login');
    }

    public function testTheAuthorLandsOnThePageAskedForBeforeTheLogin(): void
    {
        $this->client->request('GET', '/apercu/x');
        self::assertResponseRedirects('/admin/login');

        $this->signIn(self::IDENTIFIER, self::PASSWORD);

        self::assertResponseRedirects('/apercu/x');
    }

    public function testTheLoginPageShowsTranslatedLabels(): void
    {
        $this->client->request('GET', '/admin/login');

        self::assertSelectorTextContains('label[for="username"]', 'Identifiant');
        self::assertSelectorTextContains('label[for="password"]', 'Mot de passe');
        self::assertSelectorTextContains('form button[type="submit"]', 'Se connecter');
    }

    public function testAWrongCsrfTokenIsRefusedEvenWithTheRightCredentials(): void
    {
        $this->signIn(self::IDENTIFIER, self::PASSWORD, csrfToken: 'wrong');

        self::assertResponseRedirects('/admin/login');
        $this->client->followRedirect();
        self::assertSelectorTextContains('.alert-danger', 'La page de connexion a expiré');
    }

    public function testASuccessfulLoginClearsTheIdentifierCounter(): void
    {
        // A different IP for every attempt: only the identifier counter is at stake.
        for ($attempt = 1; $attempt <= 4; ++$attempt) {
            $this->signIn(self::IDENTIFIER, 'wrong password!', '10.1.0.'.$attempt);
        }
        $this->signIn(self::IDENTIFIER, self::PASSWORD, '10.1.1.1');
        self::assertResponseRedirects('/admin');
        $this->client->restart();

        for ($attempt = 1; $attempt <= 4; ++$attempt) {
            $this->signIn(self::IDENTIFIER, 'wrong password!', '10.1.2.'.$attempt);
        }
        $this->signIn(self::IDENTIFIER, self::PASSWORD, '10.1.3.1');

        self::assertResponseRedirects('/admin');
    }

    public function testASuccessfulLoginDoesNotClearTheIpCounter(): void
    {
        for ($attempt = 1; $attempt <= 4; ++$attempt) {
            $this->signIn('nobody'.$attempt, 'wrong password!', '10.2.0.1');
        }
        $this->signIn(self::IDENTIFIER, self::PASSWORD, '10.2.0.1');
        self::assertResponseRedirects('/admin');
        $this->client->restart();

        $this->signIn('nobody5', 'wrong password!', '10.2.0.1');
        $this->signIn(self::IDENTIFIER, self::PASSWORD, '10.2.0.1');

        $this->assertThrottled();
    }

    public function testIpv6AddressesOfOneSlash64ShareTheIpCounter(): void
    {
        for ($attempt = 1; $attempt <= 5; ++$attempt) {
            $this->signIn('nobody'.$attempt, 'wrong password!', '2001:db8:0:1::'.$attempt);
        }

        $this->signIn(self::IDENTIFIER, self::PASSWORD, '2001:db8:0:1:ffff:ffff:ffff:ffff');

        $this->assertThrottled();
    }

    private function signIn(string $identifier, string $password, string $ip = '127.0.0.1', ?string $csrfToken = null): void
    {
        $crawler = $this->client->request('GET', '/admin/login', server: ['REMOTE_ADDR' => $ip]);
        $values = ['_username' => $identifier, '_password' => $password];
        if (null !== $csrfToken) {
            $values['_csrf_token'] = $csrfToken;
        }

        $this->client->submit($crawler->filter('form')->form($values), serverParameters: ['REMOTE_ADDR' => $ip]);
    }

    private function assertThrottled(): void
    {
        self::assertResponseRedirects('/admin/login');
        $this->client->followRedirect();
        self::assertSelectorTextContains('.alert-danger', 'Trop de tentatives de connexion. Réessayez dans 15 minutes.');
    }
}
