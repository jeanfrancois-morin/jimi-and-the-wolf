<?php

declare(strict_types=1);

namespace App\Tests\Functional\Catalog;

use App\Catalog\Application\Song\CreateSong;
use App\Catalog\Domain\Artist\ArtistId;
use App\Catalog\Domain\Song\SongId;
use App\Catalog\Infrastructure\Admin\ArtistCrudController;
use App\Catalog\Infrastructure\Admin\CommandCrudController;
use App\Catalog\Infrastructure\Admin\DashboardController;
use App\Catalog\Infrastructure\Doctrine\DoctrineArtistAppearances;
use App\Catalog\Infrastructure\Doctrine\DoctrineArtistSongs;
use App\Identity\Application\CreateAuthor;
use App\Identity\Domain\UserId;
use App\Identity\Infrastructure\Security\UserProvider;
use App\Shared\Application\Bus\CommandBus;
use App\Tests\Unit\Catalog\Fixture\StubArtistAppearances;
use Doctrine\DBAL\Connection;
use PHPUnit\Framework\Attributes\CoversClass;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\DomCrawler\Crawler;

/**
 * Artists in the back-office (story 1.6): one list for performers and musicians (AD-4),
 * created and deleted through the use case commands (AD-6), without an edit page.
 */
#[CoversClass(ArtistCrudController::class)]
#[CoversClass(CommandCrudController::class)]
#[CoversClass(DashboardController::class)]
#[CoversClass(DoctrineArtistSongs::class)]
final class ArtistAdminTest extends WebTestCase
{
    private KernelBrowser $client;

    protected function setUp(): void
    {
        $this->client = self::createClient();

        $container = self::getContainer();
        $connection = $container->get(Connection::class);
        $connection->executeStatement('TRUNCATE app_user');
        $connection->executeStatement('TRUNCATE song, artist');

        $container->get(CommandBus::class)->dispatch(new CreateAuthor(UserId::generate()->toString(), 'jef', 'correct horse battery'));
        $this->client->loginUser($container->get(UserProvider::class)->loadUserByIdentifier('jef'));
    }

    public function testTheMenuHasOneListOfArtistsAndTheDashboardOffersToCreateOne(): void
    {
        $crawler = $this->client->request('GET', '/admin');

        self::assertResponseIsSuccessful();
        $menu = $crawler->filter('#main-menu')->text();
        self::assertStringContainsString('Artistes', $menu);
        self::assertStringContainsString('Morceaux', $menu);
        self::assertStringNotContainsString('Interprètes', $menu);
        self::assertStringNotContainsString('Musiciens', $menu);

        $link = $crawler->filter('.admin-shortcuts a')->reduce(static fn (Crawler $a): bool => 'Créer un artiste' === trim($a->text()));
        self::assertCount(1, $link);
        $this->client->click($link->link());
        self::assertResponseIsSuccessful();
        self::assertSelectorExists('form#new-Artist-form input[name="Artist[name]"]');
    }

    public function testCreatesAnArtistListedWithoutStatusNorEditNorPublish(): void
    {
        $this->createArtist('Cream');

        self::assertResponseRedirects();
        $crawler = $this->client->followRedirect();
        self::assertResponseIsSuccessful();
        self::assertSame(['Cream'], $this->listedNames($crawler));
        self::assertCount(0, $crawler->filter('.badge-status'));
        self::assertCount(0, $crawler->filter('form[action$="/publish"]'));
        self::assertCount(0, $crawler->filter('a[href$="/edit"]'));
        self::assertCount(0, $crawler->filter('[data-action-name="batchDelete"]'));
        self::assertSame(['cream'], $this->slugs());
    }

    public function testANamesakeGetsANumericSuffix(): void
    {
        $this->createArtist('Cream');
        $this->createArtist('cream');

        self::assertSame(['cream', 'cream-2'], $this->slugs());
    }

    public function testThereIsNoEditPage(): void
    {
        $this->createArtist('Cream');

        $this->client->request('GET', '/admin/artist/'.$this->artistId('Cream').'/edit');

        self::assertResponseStatusCodeSame(403);
    }

    public function testAnInvalidNameIsShownUnderTheFieldAndTheInputIsKept(): void
    {
        foreach ([
            '' => 'Saisissez le nom de l\'artiste.',
            '!!!' => 'Le nom doit contenir au moins une lettre ou un chiffre.',
            "Cr\u{200B}eam" => 'Le nom contient un caractère invisible',
            str_repeat('a', 151) => 'Le nom compte 150 caractères au plus.',
        ] as $name => $message) {
            $crawler = $this->createArtist((string) $name);

            self::assertResponseStatusCodeSame(422);
            $group = $crawler->filter('[name="Artist[name]"]')->closest('.form-group') ?? new Crawler();
            self::assertStringContainsString($message, $group->text());
            self::assertSame((string) $name, $crawler->filter('input[name="Artist[name]"]')->attr('value') ?? '');
        }

        self::assertSame([], $this->slugs());
    }

    public function testTheListIsSortedAlphabeticallyIgnoringAccents(): void
    {
        foreach (['Jimi Hendrix', 'Éric Clapton', 'Cream', 'eagles'] as $name) {
            $this->createArtist($name);
        }

        $crawler = $this->client->request('GET', '/admin/artist');

        self::assertSame(['Cream', 'eagles', 'Éric Clapton', 'Jimi Hendrix'], $this->listedNames($crawler));
    }

    public function testDeletesAnArtist(): void
    {
        $this->createArtist('Cream');

        $this->delete($this->artistId('Cream'));

        self::assertResponseRedirects();
        self::assertSame([], $this->slugs());
    }

    public function testAnArtistWhoPerformsASongIsNotDeletedAndTheReasonIsShown(): void
    {
        $this->createArtist('Cream');
        $id = $this->artistId('Cream');
        self::getContainer()->get(CommandBus::class)->dispatch(new CreateSong(SongId::generate()->toString(), 'Crossroads', $id));

        $this->delete($id);
        $crawler = $this->client->followRedirect();

        self::assertStringContainsString('Cet artiste interprète des morceaux.', $crawler->filter('.alert')->text());
        self::assertSame(['cream'], $this->slugs());
    }

    public function testAnArtistWhoPlaysInAppearancesIsNotDeletedAndTheReasonIsShown(): void
    {
        $this->createArtist('Cream');
        $id = $this->artistId('Cream');
        $crawler = $this->client->request('GET', '/admin/artist');
        $token = $crawler->filter('input[name="token"]')->attr('value');

        // Appearances come with story 1.7: the port answers "yes" for this artist.
        $this->client->disableReboot();
        self::getContainer()->set(DoctrineArtistAppearances::class, new StubArtistAppearances(ArtistId::fromString($id)));

        $this->client->request('POST', '/admin/artist/'.$id.'/delete', ['token' => $token]);
        $crawler = $this->client->followRedirect();

        self::assertStringContainsString('Cet artiste joue dans des apparitions.', $crawler->filter('.alert')->text());
        self::assertSame(['cream'], $this->slugs());
    }

    public function testAnAnonymousVisitorIsSentToTheLoginPage(): void
    {
        $this->client->request('GET', '/logout');
        $this->client->restart();

        $this->client->request('GET', '/admin/artist');

        self::assertResponseRedirects();
        self::assertStringContainsString('/login', (string) $this->client->getResponse()->headers->get('Location'));
    }

    private function createArtist(string $name): Crawler
    {
        $crawler = $this->client->request('GET', '/admin/artist/new');
        $form = $crawler->filter('form#new-Artist-form')->form();
        $form->setValues(['Artist[name]' => $name]);

        return $this->client->submit($form);
    }

    private function delete(string $id): void
    {
        $crawler = $this->client->request('GET', '/admin/artist');
        $token = $crawler->filter('input[name="token"]')->attr('value');
        $this->client->request('POST', '/admin/artist/'.$id.'/delete', ['token' => $token]);
    }

    private function artistId(string $name): string
    {
        $id = self::getContainer()->get(Connection::class)->fetchOne('SELECT id FROM artist WHERE name = :name ORDER BY slug LIMIT 1', ['name' => $name]);
        self::assertIsString($id);

        return $id;
    }

    /**
     * @return list<string>
     */
    private function slugs(): array
    {
        $slugs = self::getContainer()->get(Connection::class)->fetchFirstColumn('SELECT slug FROM artist ORDER BY slug');
        self::assertContainsOnlyString($slugs);

        return $slugs;
    }

    /**
     * @return list<string>
     */
    private function listedNames(Crawler $crawler): array
    {
        return $crawler->filter('tbody tr td[data-column="name"]')->each(static fn (Crawler $cell): string => trim($cell->text()));
    }
}
