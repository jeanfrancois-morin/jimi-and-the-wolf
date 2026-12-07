<?php

declare(strict_types=1);

namespace App\Tests\Functional\Catalog;

use App\Catalog\Application\Artist\CreateArtist;
use App\Catalog\Domain\Artist\ArtistId;
use App\Catalog\Domain\Song\Song;
use App\Catalog\Infrastructure\Admin\ArtistNames;
use App\Catalog\Infrastructure\Admin\CommandCrudController;
use App\Catalog\Infrastructure\Admin\DashboardController;
use App\Catalog\Infrastructure\Admin\SongCrudController;
use App\Catalog\Infrastructure\Doctrine\DoctrineSongAppearances;
use App\Identity\Application\CreateAuthor;
use App\Identity\Domain\UserId;
use App\Identity\Infrastructure\Security\UserProvider;
use App\Shared\Application\Bus\CommandBus;
use App\Tests\Unit\Catalog\Fixture\StubSongAppearances;
use Doctrine\DBAL\Connection;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\Attributes\CoversClass;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\DomCrawler\Crawler;

/**
 * Songs in the back-office (story 1.6): EasyAdmin sends the use case commands (AD-6).
 */
#[CoversClass(SongCrudController::class)]
#[CoversClass(CommandCrudController::class)]
#[CoversClass(ArtistNames::class)]
#[CoversClass(DashboardController::class)]
final class SongAdminTest extends WebTestCase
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

        $this->createArtist('Robert Johnson');
        $this->createArtist('Cream');
    }

    public function testTheDashboardOffersToCreateASong(): void
    {
        $crawler = $this->client->request('GET', '/admin');

        $link = $crawler->filter('.admin-shortcuts a')->reduce(static fn (Crawler $a): bool => 'Créer un morceau' === trim($a->text()));
        self::assertCount(1, $link);

        $this->client->click($link->link());
        self::assertResponseIsSuccessful();
        self::assertSelectorExists('form#new-Song-form input[name="Song[title]"]');
        // No min nor max: EasyAdmin would block the form without the message of the server.
        self::assertSelectorNotExists('input[name="Song[year]"][min], input[name="Song[year]"][max]');
    }

    public function testTheFormOffersAllTheArtistsSortedByName(): void
    {
        $this->createArtist('Éric Clapton');
        $this->createArtist('Cream');

        $crawler = $this->client->request('GET', '/admin/song/new');

        $performers = $crawler->filter('select[name="Song[performerId]"] option')->each(static fn (Crawler $option): string => trim($option->text()));
        self::assertSame(['Choisissez un interprète', 'Cream (cream)', 'Cream (cream-2)', 'Éric Clapton', 'Robert Johnson'], $performers);
    }

    public function testCreatesASongListedWithItsPerformerYearAndAlbum(): void
    {
        $this->createSong('Crossroads', 'Cream', '1968', 'Wheels of Fire');

        self::assertResponseRedirects();
        $crawler = $this->client->followRedirect();
        self::assertResponseIsSuccessful();
        $row = $this->rowOf($crawler, 'Crossroads');
        self::assertCount(1, $row);
        self::assertSame('Cream', trim($row->filter('td[data-column="performerId"]')->text()));
        self::assertSame('1968', trim($row->filter('td[data-column="year"]')->text()));
        self::assertSame('Wheels of Fire', trim($row->filter('td[data-column="album"]')->text()));
        self::assertCount(0, $crawler->filter('.badge-status'));
        self::assertCount(0, $crawler->filter('form[action$="/publish"]'));
        self::assertCount(0, $crawler->filter('[data-action-name="batchDelete"]'));

        self::assertSame('crossroads', $this->song('Crossroads')->slug()->toString());
    }

    public function testASongWithoutYearNorAlbumIsCreated(): void
    {
        $this->createSong('Crossroads', 'Cream');

        self::assertResponseRedirects();
        $song = $this->song('Crossroads');
        self::assertNull($song->year());
        self::assertNull($song->album());

        $crawler = $this->client->request('GET', '/admin/song');
        self::assertSame('', trim($this->rowOf($crawler, 'Crossroads')->filter('td[data-column="year"]')->text()));
        self::assertSame('', trim($this->rowOf($crawler, 'Crossroads')->filter('td[data-column="album"]')->text()));
    }

    public function testATakenTitleAddsThePerformerThenANumericSuffix(): void
    {
        $this->createSong('Cross Road Blues', 'Robert Johnson');
        $this->createSong('Crossroads', 'Robert Johnson');
        $this->createSong('Crossroads', 'Cream');
        $this->createSong('Crossroads', 'Cream');

        $slugs = self::getContainer()->get(Connection::class)->fetchFirstColumn('SELECT slug FROM song ORDER BY slug');
        self::assertSame(['cross-road-blues', 'crossroads', 'crossroads-cream', 'crossroads-cream-2'], $slugs);
    }

    public function testAYearOutOfRangeIsShownUnderTheFieldAndTheInputIsKept(): void
    {
        $nextYear = (string) ((int) date('Y') + 1);

        foreach (['1849', $nextYear] as $year) {
            $crawler = $this->createSong('Crossroads', 'Cream', $year, 'Wheels of Fire');

            self::assertResponseStatusCodeSame(422);
            self::assertStringContainsString('Saisissez une année entre 1850 et', $this->fieldGroup($crawler, 'year')->text());
            self::assertSame('Crossroads', $crawler->filter('input[name="Song[title]"]')->attr('value'));
            self::assertSame('Wheels of Fire', $crawler->filter('input[name="Song[album]"]')->attr('value'));
        }

        self::assertSame(0, $this->songCount());
    }

    public function testEveryRefusedValueIsShownUnderItsFieldAtOnce(): void
    {
        $crawler = $this->createSong('!!!', 'Cream', '1849', "Wheels\u{200B} of Fire");

        self::assertResponseStatusCodeSame(422);
        self::assertStringContainsString('Le titre doit contenir au moins une lettre ou un chiffre.', $this->fieldGroup($crawler, 'title')->text());
        self::assertStringContainsString('Saisissez une année entre 1850 et', $this->fieldGroup($crawler, 'year')->text());
        self::assertStringContainsString('L\'album contient un caractère invisible', $this->fieldGroup($crawler, 'album')->text());
        self::assertSame(0, $this->songCount());
    }

    public function testTheFormSaysWhatTheAsteriskMeansAndTiesTheFormatToEachField(): void
    {
        $crawler = $this->client->request('GET', '/admin/song/new');

        self::assertSelectorTextSame('form#new-Song-form .admin-required-legend', 'Les champs marqués d\'un astérisque (*) sont obligatoires.');
        foreach (['title' => '150 caractères au plus', 'year' => 'entre 1850 et '.date('Y'), 'album' => '150 caractères au plus'] as $field => $format) {
            $input = $crawler->filter(\sprintf('input[name="Song[%s]"]', $field));
            self::assertSame(\sprintf('Song_%s_help', $field), $input->attr('aria-describedby'));
            self::assertStringContainsString($format, $crawler->filter(\sprintf('#Song_%s_help', $field))->text());
            self::assertNull($input->attr('aria-invalid'));
        }
    }

    public function testARefusedFieldIsMarkedInvalidAndTiedToItsMessage(): void
    {
        $crawler = $this->createSong('Crossroads', 'Cream', '1849');

        $year = $crawler->filter('input[name="Song[year]"]');
        self::assertSame('true', $year->attr('aria-invalid'));
        self::assertSame('Song_year_help Song_year_error', $year->attr('aria-describedby'));
        self::assertStringContainsString('Saisissez une année entre 1850 et', $crawler->filter('#Song_year_error')->text());
        self::assertNull($crawler->filter('input[name="Song[title]"]')->attr('aria-invalid'));
    }

    public function testAMissingPerformerIsShownUnderItsField(): void
    {
        $crawler = $this->client->request('GET', '/admin/song/new');
        $form = $crawler->filter('form#new-Song-form')->form();
        $form->setValues(['Song[title]' => 'Crossroads']);
        $crawler = $this->client->submit($form);

        self::assertResponseStatusCodeSame(422);
        self::assertStringContainsString('Choisissez l\'interprète du morceau.', $this->fieldGroup($crawler, 'performerId')->text());
        self::assertSame(0, $this->songCount());
    }

    public function testAnInvalidTitleOrAlbumIsShownUnderItsField(): void
    {
        $crawler = $this->createSong('!!!', 'Cream', album: 'Gardé');
        self::assertResponseStatusCodeSame(422);
        self::assertStringContainsString('Le titre doit contenir au moins une lettre ou un chiffre.', $this->fieldGroup($crawler, 'title')->text());
        self::assertSame('!!!', $crawler->filter('input[name="Song[title]"]')->attr('value'));
        self::assertSame('Gardé', $crawler->filter('input[name="Song[album]"]')->attr('value'));

        $crawler = $this->createSong(str_repeat('a', 151), 'Cream');
        self::assertStringContainsString('Le titre compte 150 caractères au plus.', $this->fieldGroup($crawler, 'title')->text());

        $crawler = $this->createSong('Crossroads', 'Cream', album: "Wheels\u{200B} of Fire");
        self::assertStringContainsString('L\'album contient un caractère invisible', $this->fieldGroup($crawler, 'album')->text());

        self::assertSame(0, $this->songCount());
    }

    public function testATitleWithMarkupIsEscapedInTheListAndTheEditPageTitle(): void
    {
        $this->createArtist('<b>Evil</b>');
        $this->createSong('<img src=x onerror=alert(1)> Blues', '<b>Evil</b>', album: '<i>Live</i>');

        $crawler = $this->client->request('GET', '/admin/song');
        self::assertCount(0, $crawler->filter('tbody img[onerror], tbody b, tbody i'));
        $row = $this->rowOf($crawler, '<img src=x onerror=alert(1)> Blues');
        self::assertSame('<b>Evil</b>', trim($row->filter('td[data-column="performerId"]')->text()));
        self::assertSame('<i>Live</i>', trim($row->filter('td[data-column="album"]')->text()));

        $crawler = $this->client->request('GET', $this->editUrl('<img src=x onerror=alert(1)> Blues'));
        self::assertCount(0, $crawler->filter('h1 img[onerror]'));
        self::assertSelectorTextContains('h1', 'Morceau « <img src=x onerror=alert(1)> Blues »');
    }

    public function testTheEditFormChangesThePerformerTheYearAndTheAlbumButNotTheTitle(): void
    {
        $this->createSong('Crossroads', 'Robert Johnson', '1936');
        $crawler = $this->client->request('GET', $this->editUrl('Crossroads'));

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', 'Morceau « Crossroads »');
        self::assertSelectorNotExists('input[name="Song[title]"]');
        self::assertCount(0, $crawler->filter('.badge-status'));
        self::assertCount(0, $crawler->filter('form[action$="/publish"]'));

        $form = $crawler->filter('form#edit-Song-form')->form();
        $form->setValues([
            'Song[performerId]' => $this->artistId('Cream'),
            'Song[year]' => '1968',
            'Song[album]' => 'Wheels of Fire',
        ]);
        $this->client->submit($form);

        self::assertResponseRedirects();
        $song = $this->song('Crossroads');
        self::assertSame($this->artistId('Cream'), $song->performerId()->toString());
        self::assertSame(1968, $song->year());
        self::assertSame('Wheels of Fire', $song->album());
        self::assertSame('Crossroads', $song->title());
        self::assertSame('crossroads', $song->slug()->toString());

        $crawler = $this->client->request('GET', $this->editUrl('Crossroads'));
        $form = $crawler->filter('form#edit-Song-form')->form();
        $form->setValues(['Song[year]' => '', 'Song[album]' => '']);
        $this->client->submit($form);

        $song = $this->song('Crossroads');
        self::assertNull($song->year());
        self::assertNull($song->album());
    }

    public function testTheEditFormIsPrefilledAndKeepsTheYearAndTheAlbumUntouched(): void
    {
        $this->createSong('Crossroads', 'Robert Johnson', '1968', 'Wheels of Fire');
        $crawler = $this->client->request('GET', $this->editUrl('Crossroads'));

        self::assertSame('1968', $crawler->filter('input[name="Song[year]"]')->attr('value'));
        self::assertSame('Wheels of Fire', $crawler->filter('input[name="Song[album]"]')->attr('value'));

        $form = $crawler->filter('form#edit-Song-form')->form();
        $form->setValues(['Song[performerId]' => $this->artistId('Cream')]);
        $this->client->submit($form);

        self::assertResponseRedirects();
        $song = $this->song('Crossroads');
        self::assertSame($this->artistId('Cream'), $song->performerId()->toString());
        self::assertSame(1968, $song->year());
        self::assertSame('Wheels of Fire', $song->album());
    }

    public function testAPerformerDeletedMeanwhileIsShownUnderThePerformerField(): void
    {
        $this->createArtist('Eric Clapton');
        $crawler = $this->client->request('GET', '/admin/song/new');
        $form = $crawler->filter('form#new-Song-form')->form();
        $form->setValues([
            'Song[title]' => 'Layla',
            'Song[performerId]' => $this->artistId('Eric Clapton'),
        ]);
        self::getContainer()->get(Connection::class)->executeStatement("DELETE FROM artist WHERE name = 'Eric Clapton'");

        $crawler = $this->client->submit($form);

        self::assertResponseStatusCodeSame(422);
        // The choices are read again on submit: the deleted artist is no longer one of them.
        self::assertStringContainsString('Le choix sélectionné est invalide.', $this->fieldGroup($crawler, 'performerId')->text());
        self::assertSame(0, $this->songCount());
    }

    public function testARefusedEditShowsTheReasonUnderTheFieldAndKeepsTheInput(): void
    {
        $this->createSong('Crossroads', 'Cream', '1968');
        $crawler = $this->client->request('GET', $this->editUrl('Crossroads'));

        $form = $crawler->filter('form#edit-Song-form')->form();
        $form->setValues(['Song[year]' => '1849', 'Song[album]' => 'Gardé']);
        $crawler = $this->client->submit($form);

        self::assertResponseStatusCodeSame(422);
        self::assertStringContainsString('Saisissez une année entre 1850 et', $this->fieldGroup($crawler, 'year')->text());
        self::assertSame('Gardé', $crawler->filter('input[name="Song[album]"]')->attr('value'));
        self::assertSame(1968, $this->song('Crossroads')->year());
        self::assertNull($this->song('Crossroads')->album());
    }

    public function testDeletesASong(): void
    {
        $this->createSong('Crossroads', 'Cream');
        $id = $this->song('Crossroads')->id();
        $crawler = $this->client->request('GET', '/admin/song');

        $token = $crawler->filter('input[name="token"]')->attr('value');
        $this->client->request('POST', '/admin/song/'.$id.'/delete', ['token' => $token]);

        self::assertResponseRedirects();
        self::assertSame(0, $this->songCount());
    }

    public function testASongWithAppearancesIsNotDeletedAndTheReasonIsShown(): void
    {
        $this->createSong('Crossroads', 'Cream');
        $id = $this->song('Crossroads')->id();
        $crawler = $this->client->request('GET', '/admin/song');
        $token = $crawler->filter('input[name="token"]')->attr('value');

        // Appearances come with story 1.7: the port answers "yes" for this song.
        $this->client->disableReboot();
        self::getContainer()->set(DoctrineSongAppearances::class, new StubSongAppearances($id));

        $this->client->request('POST', '/admin/song/'.$id.'/delete', ['token' => $token]);
        $crawler = $this->client->followRedirect();

        self::assertStringContainsString('Ce morceau a des apparitions.', $crawler->filter('.alert')->text());
        self::assertSame(1, $this->songCount());
    }

    public function testTheListIsSortedByTitleIgnoringAccents(): void
    {
        foreach (['Voodoo Child', 'Éclipse', 'Crossroads', 'echoes'] as $title) {
            $this->createSong($title, 'Cream');
        }

        $crawler = $this->client->request('GET', '/admin/song');

        $titles = $crawler->filter('tbody tr td[data-column="title"]')->each(static fn (Crawler $cell): string => trim($cell->text()));
        self::assertSame(['Crossroads', 'echoes', 'Éclipse', 'Voodoo Child'], $titles);
    }

    public function testAnAnonymousVisitorIsSentToTheLoginPage(): void
    {
        $this->client->request('GET', '/logout');
        $this->client->restart();

        $this->client->request('GET', '/admin/song');

        self::assertResponseRedirects();
        self::assertStringContainsString('/login', (string) $this->client->getResponse()->headers->get('Location'));
    }

    private function createArtist(string $name): void
    {
        self::getContainer()->get(CommandBus::class)->dispatch(new CreateArtist(ArtistId::generate()->toString(), $name));
    }

    private function createSong(string $title, string $performer, string $year = '', string $album = ''): Crawler
    {
        $crawler = $this->client->request('GET', '/admin/song/new');
        $form = $crawler->filter('form#new-Song-form')->form();
        $form->setValues([
            'Song[title]' => $title,
            'Song[performerId]' => $this->artistId($performer),
            'Song[year]' => $year,
            'Song[album]' => $album,
        ]);

        return $this->client->submit($form);
    }

    private function artistId(string $name): string
    {
        $id = self::getContainer()->get(Connection::class)->fetchOne('SELECT id FROM artist WHERE name = :name ORDER BY slug LIMIT 1', ['name' => $name]);
        self::assertIsString($id);

        return $id;
    }

    private function song(string $title): Song
    {
        $entityManager = self::getContainer()->get(EntityManagerInterface::class);
        $entityManager->clear();

        $song = $entityManager->getRepository(Song::class)->findOneBy(['title' => $title]);
        self::assertInstanceOf(Song::class, $song);

        return $song;
    }

    private function songCount(): int
    {
        $count = self::getContainer()->get(Connection::class)->fetchOne('SELECT COUNT(*) FROM song');
        self::assertIsInt($count);

        return $count;
    }

    private function editUrl(string $title): string
    {
        return '/admin/song/'.$this->song($title)->id().'/edit';
    }

    /**
     * The form group of a field, with its label, its widget and its errors.
     */
    private function fieldGroup(Crawler $crawler, string $field): Crawler
    {
        return $crawler->filter(\sprintf('[name="Song[%s]"]', $field))->closest('.form-group') ?? new Crawler();
    }

    private function rowOf(Crawler $crawler, string $title): Crawler
    {
        return $crawler->filter('tbody tr')->reduce(
            static fn (Crawler $row): bool => trim($row->filter('td[data-column="title"]')->text()) === $title,
        );
    }
}
