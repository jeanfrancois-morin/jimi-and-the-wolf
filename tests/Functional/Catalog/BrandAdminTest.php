<?php

declare(strict_types=1);

namespace App\Tests\Functional\Catalog;

use App\Catalog\Application\Model\CreateModel;
use App\Catalog\Domain\Brand\Brand;
use App\Catalog\Domain\Model\ModelId;
use App\Catalog\Infrastructure\Admin\BrandCrudController;
use App\Catalog\Infrastructure\Admin\CommandCrudController;
use App\Catalog\Infrastructure\Admin\DashboardController;
use App\Catalog\Infrastructure\Admin\Form\CommandDataMapper;
use App\Catalog\Infrastructure\Doctrine\DoctrineBrandModels;
use App\Identity\Application\CreateAuthor;
use App\Identity\Domain\UserId;
use App\Identity\Infrastructure\Security\UserProvider;
use App\Shared\Application\Bus\CommandBus;
use Doctrine\DBAL\Connection;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\Attributes\CoversClass;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\DomCrawler\Crawler;

/**
 * Brands in the back-office (story 1.4): EasyAdmin sends the use case commands (AD-6).
 */
#[CoversClass(BrandCrudController::class)]
#[CoversClass(CommandCrudController::class)]
#[CoversClass(CommandDataMapper::class)]
#[CoversClass(DashboardController::class)]
#[CoversClass(DoctrineBrandModels::class)]
final class BrandAdminTest extends WebTestCase
{
    private KernelBrowser $client;

    protected function setUp(): void
    {
        $this->client = self::createClient();

        $container = self::getContainer();
        $connection = $container->get(Connection::class);
        $connection->executeStatement('TRUNCATE app_user');
        $connection->executeStatement('TRUNCATE model, brand');

        $container->get(CommandBus::class)->dispatch(new CreateAuthor(UserId::generate()->toString(), 'jef', 'correct horse battery'));
        $this->client->loginUser($container->get(UserProvider::class)->loadUserByIdentifier('jef'));
    }

    public function testTheDashboardOffersToCreateABrand(): void
    {
        $crawler = $this->client->request('GET', '/admin');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('.admin-shortcuts a', 'Créer une marque');
        self::assertSelectorTextContains('#main-menu', 'Marques');

        $this->client->click($crawler->filter('.admin-shortcuts a')->link());
        self::assertResponseIsSuccessful();
        self::assertSelectorExists('form#new-Brand-form input[name="Brand[name]"]');
    }

    public function testCreatesADraftBrandListedWithItsBadge(): void
    {
        $this->createBrand('Fender', '<div>Une marque de <strong>Fullerton</strong>.<script>alert(1)</script></div>');

        self::assertResponseRedirects();
        $crawler = $this->client->followRedirect();
        self::assertResponseIsSuccessful();
        self::assertSame('Brouillon', trim($this->rowOf($crawler, 'Fender')->filter('.badge-status')->text()));

        $brand = $this->brand('Fender');
        self::assertSame('fender', $brand->slug()->toString());
        self::assertFalse($brand->isPublished());
        self::assertSame('<div>Une marque de <strong>Fullerton</strong>.</div>', $brand->presentation());
    }

    public function testASecondBrandOfTheSameNameGetsANumericSuffix(): void
    {
        $this->createBrand('Fender');
        $this->createBrand('fender');

        $slugs = self::getContainer()->get(Connection::class)->fetchFirstColumn('SELECT slug FROM brand ORDER BY slug');
        self::assertSame(['fender', 'fender-2'], $slugs);
    }

    public function testAnInvalidNameIsShownUnderTheFieldAndTheInputIsKept(): void
    {
        $crawler = $this->createBrand('!!!', '<div>Gardée</div>');

        self::assertResponseStatusCodeSame(422);
        self::assertStringContainsString(
            'Le nom doit contenir au moins une lettre ou un chiffre.',
            $crawler->filter('form#new-Brand-form')->text(),
        );
        self::assertSame('!!!', $crawler->filter('input[name="Brand[name]"]')->attr('value'));
        self::assertSame('<div>Gardée</div>', $crawler->filter('textarea[name="Brand[presentation]"]')->text());
        self::assertSame(0, self::getContainer()->get(Connection::class)->fetchOne('SELECT COUNT(*) FROM brand'));
    }

    public function testAnInvisibleCharacterIsNamedInTheError(): void
    {
        $crawler = $this->createBrand("Fen\u{200B}der");

        self::assertResponseStatusCodeSame(422);
        self::assertStringContainsString('caractère invisible ou de contrôle', $crawler->filter('form#new-Brand-form')->text());
    }

    public function testANameWithMarkupIsEscapedInTheEditPageTitle(): void
    {
        $this->createBrand('<img src=x onerror=alert(1)> Fender');

        $crawler = $this->client->request('GET', '/admin/brand/'.$this->brand('<img src=x onerror=alert(1)> Fender')->id().'/edit');

        self::assertResponseIsSuccessful();
        self::assertCount(0, $crawler->filter('img[onerror]'));
        self::assertSelectorTextContains('h1', 'Marque « <img src=x onerror=alert(1)> Fender »');
    }

    public function testPublishesThenUnpublishesAndKeepsTheFirstPublicationDate(): void
    {
        $this->createBrand('Gibson');
        $crawler = $this->client->followRedirect();

        $this->client->submit($this->actionForm($crawler, 'Gibson', 'publish'));
        self::assertResponseRedirects('http://localhost/admin/brand');
        $crawler = $this->client->followRedirect();
        self::assertSame('Publié', trim($this->rowOf($crawler, 'Gibson')->filter('.badge-status')->text()));
        $firstPublishedAt = $this->brand('Gibson')->firstPublishedAt();
        self::assertNotNull($firstPublishedAt);

        $this->client->submit($this->actionForm($crawler, 'Gibson', 'unpublish'));
        $crawler = $this->client->followRedirect();
        self::assertSame('Brouillon', trim($this->rowOf($crawler, 'Gibson')->filter('.badge-status')->text()));
        self::assertEquals($firstPublishedAt, $this->brand('Gibson')->firstPublishedAt());
    }

    public function testAReplayedPublicationChangesNothingAndSaysSo(): void
    {
        $this->createBrand('Gibson');
        $crawler = $this->client->followRedirect();
        $form = $this->actionForm($crawler, 'Gibson', 'publish');

        $this->client->submit($form);
        $firstPublishedAt = $this->brand('Gibson')->firstPublishedAt();
        $this->client->request('GET', '/admin/brand');
        $this->client->submit($form);

        $crawler = $this->client->followRedirect();
        self::assertStringContainsString('Le statut de cette marque a déjà changé.', $crawler->filter('.alert')->text());
        self::assertEquals($firstPublishedAt, $this->brand('Gibson')->firstPublishedAt());
    }

    public function testAnActionCannotBeTriggeredWithGet(): void
    {
        $this->createBrand('Gibson');

        $this->client->request('GET', '/admin/brand/'.$this->brand('Gibson')->id().'/publish');

        self::assertResponseStatusCodeSame(405);
        self::assertFalse($this->brand('Gibson')->isPublished());
    }

    public function testAnActionPostedFromAnotherOriginIsRefused(): void
    {
        $this->createBrand('Gibson');
        $url = '/admin/brand/'.$this->brand('Gibson')->id().'/publish';

        $this->client->request('POST', $url, server: ['HTTP_ORIGIN' => 'https://evil.localhost']);
        self::assertResponseStatusCodeSame(403);

        // Neither Origin nor Referer, a foreign Referer, or an opaque origin: refused as well.
        $this->client->getHistory()->clear();
        $this->client->request('POST', $url);
        self::assertResponseStatusCodeSame(403);

        $this->client->getHistory()->clear();
        $this->client->request('POST', $url, server: ['HTTP_REFERER' => 'https://evil.localhost/admin/brand']);
        self::assertResponseStatusCodeSame(403);

        $this->client->getHistory()->clear();
        $this->client->request('POST', $url, server: ['HTTP_ORIGIN' => 'null']);
        self::assertResponseStatusCodeSame(403);

        // Same host on another port: another origin.
        $this->client->getHistory()->clear();
        $this->client->request('POST', $url, server: ['HTTP_ORIGIN' => 'http://localhost:8080']);
        self::assertResponseStatusCodeSame(403);

        self::assertFalse($this->brand('Gibson')->isPublished());
    }

    public function testASameOriginPostWithoutRefererGoesBackToTheList(): void
    {
        $this->createBrand('Gibson');
        $url = '/admin/brand/'.$this->brand('Gibson')->id().'/publish';

        // What a browser sends with Referrer-Policy: no-referrer.
        $this->client->getHistory()->clear();
        $this->client->request('POST', $url, server: ['HTTP_ORIGIN' => 'http://localhost']);

        self::assertResponseRedirects('/admin/brand');
        self::assertTrue($this->brand('Gibson')->isPublished());
    }

    public function testThePublishActionOfTheEditPageGoesBackToIt(): void
    {
        $this->createBrand('Gibson');
        $editUrl = 'http://localhost/admin/brand/'.$this->brand('Gibson')->id().'/edit';

        $crawler = $this->client->request('GET', $editUrl);
        $this->client->submit($crawler->filter('form[action$="/publish"]')->form());

        self::assertResponseRedirects($editUrl);
        self::assertTrue($this->brand('Gibson')->isPublished());
    }

    public function testTheEditFormChangesThePresentationButNotTheName(): void
    {
        $this->createBrand('Gibson', '<div>Avant</div>');
        $crawler = $this->client->request('GET', '/admin/brand/'.$this->brand('Gibson')->id().'/edit');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', 'Marque « Gibson »');
        self::assertSelectorNotExists('input[name="Brand[name]"]');
        self::assertSame('<div>Avant</div>', $crawler->filter('textarea[name="Brand[presentation]"]')->text());
        /** @var array{blockAttributes: array<string, array{tagName: string}>, lang: array<string, string>} $trixConfig */
        $trixConfig = json_decode((string) $crawler->filter('textarea[name="Brand[presentation]"]')->attr('data-trix-editor-config'), true, flags: \JSON_THROW_ON_ERROR);
        self::assertSame(['heading2', 'heading3'], array_keys($trixConfig['blockAttributes']));
        self::assertSame('h2', $trixConfig['blockAttributes']['heading2']['tagName']);
        self::assertSame('Intertitre', $trixConfig['lang']['heading2']);

        $form = $crawler->filter('form#edit-Brand-form')->form();
        $form->setValues(['Brand[presentation]' => '<div>Après <a href="https://www.gibson.com">site</a></div>']);
        $this->client->submit($form);

        self::assertResponseRedirects();
        $brand = $this->brand('Gibson');
        self::assertSame('Gibson', $brand->name());
        self::assertSame('<div>Après <a href="https://www.gibson.com" rel="noopener noreferrer">site</a></div>', $brand->presentation());
    }

    public function testDeletesABrand(): void
    {
        $this->createBrand('Gibson');
        $id = $this->brand('Gibson')->id();
        $crawler = $this->client->request('GET', '/admin/brand');

        $token = $crawler->filter('input[name="token"]')->attr('value');
        $this->client->request('POST', '/admin/brand/'.$id.'/delete', ['token' => $token]);

        self::assertResponseRedirects();
        self::assertSame(0, self::getContainer()->get(Connection::class)->fetchOne('SELECT COUNT(*) FROM brand'));
    }

    public function testABrandWithModelsIsNotDeletedAndTheReasonIsShown(): void
    {
        $this->createBrand('Gibson');
        $id = $this->brand('Gibson')->id();
        self::getContainer()->get(CommandBus::class)->dispatch(
            new CreateModel(ModelId::generate()->toString(), $id->toString(), 'Les Paul', 'guitare-electrique', 1952),
        );
        $crawler = $this->client->request('GET', '/admin/brand');
        $token = $crawler->filter('input[name="token"]')->attr('value');

        $this->client->request('POST', '/admin/brand/'.$id.'/delete', ['token' => $token]);
        $crawler = $this->client->followRedirect();

        self::assertStringContainsString('Cette marque a des modèles.', $crawler->filter('.alert')->text());
        self::assertSame(1, self::getContainer()->get(Connection::class)->fetchOne('SELECT COUNT(*) FROM brand'));
    }

    public function testTheListIsSortedAlphabeticallyIgnoringAccents(): void
    {
        foreach (['Zemaitis', 'Épiphone', 'Eastman', 'Fender'] as $name) {
            $this->createBrand($name);
        }

        $crawler = $this->client->request('GET', '/admin/brand');

        $names = $crawler->filter('tbody tr td[data-column="name"]')->each(static fn (Crawler $cell): string => trim($cell->text()));
        self::assertSame(['Eastman', 'Épiphone', 'Fender', 'Zemaitis'], $names);
    }

    public function testThereIsNoBatchDeleteNorDetailPage(): void
    {
        $this->createBrand('Gibson');

        $crawler = $this->client->request('GET', '/admin/brand');
        self::assertCount(0, $crawler->filter('[data-action-name="batchDelete"]'));
        self::assertCount(0, $crawler->filter('a[href$="/admin/brand/'.$this->brand('Gibson')->id().'"]'));
    }

    private function createBrand(string $name, string $presentation = ''): Crawler
    {
        $crawler = $this->client->request('GET', '/admin/brand/new');
        $form = $crawler->filter('form#new-Brand-form')->form();
        $form->setValues(['Brand[name]' => $name, 'Brand[presentation]' => $presentation]);

        return $this->client->submit($form);
    }

    private function brand(string $name): Brand
    {
        $entityManager = self::getContainer()->get(EntityManagerInterface::class);
        $entityManager->clear();

        $brand = $entityManager->getRepository(Brand::class)->findOneBy(['name' => $name]);
        self::assertInstanceOf(Brand::class, $brand);

        return $brand;
    }

    private function rowOf(Crawler $crawler, string $name): Crawler
    {
        return $crawler->filter('tbody tr')->reduce(
            static fn (Crawler $row): bool => str_contains($row->filter('td[data-column="name"]')->text(), $name),
        );
    }

    private function actionForm(Crawler $crawler, string $name, string $action): \Symfony\Component\DomCrawler\Form
    {
        return $this->rowOf($crawler, $name)->filter(\sprintf('form[action$="/%s"]', $action))->form();
    }
}
