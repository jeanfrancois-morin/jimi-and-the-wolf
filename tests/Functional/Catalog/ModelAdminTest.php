<?php

declare(strict_types=1);

namespace App\Tests\Functional\Catalog;

use App\Catalog\Application\Brand\CreateBrand;
use App\Catalog\Domain\Brand\BrandId;
use App\Catalog\Domain\Model\Model;
use App\Catalog\Infrastructure\Admin\BrandNames;
use App\Catalog\Infrastructure\Admin\CommandCrudController;
use App\Catalog\Infrastructure\Admin\DashboardController;
use App\Catalog\Infrastructure\Admin\EditRefused;
use App\Catalog\Infrastructure\Admin\ModelCrudController;
use App\Catalog\Infrastructure\Doctrine\DoctrineModelAppearances;
use App\Identity\Application\CreateAuthor;
use App\Identity\Domain\UserId;
use App\Identity\Infrastructure\Security\UserProvider;
use App\Shared\Application\Bus\CommandBus;
use App\Tests\Unit\Catalog\Fixture\StubModelAppearances;
use Doctrine\DBAL\Connection;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\Attributes\CoversClass;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\DomCrawler\Crawler;
use Symfony\Component\DomCrawler\Form;

/**
 * Models in the back-office (story 1.5), "instruments" in the interface: EasyAdmin sends the
 * use case commands (AD-6).
 */
#[CoversClass(ModelCrudController::class)]
#[CoversClass(CommandCrudController::class)]
#[CoversClass(EditRefused::class)]
#[CoversClass(BrandNames::class)]
#[CoversClass(DashboardController::class)]
final class ModelAdminTest extends WebTestCase
{
    private KernelBrowser $client;

    protected function setUp(): void
    {
        $this->client = self::createClient();

        $container = self::getContainer();
        $connection = $container->get(Connection::class);
        $connection->executeStatement('TRUNCATE app_user');
        $connection->executeStatement('TRUNCATE model, brand');

        $bus = $container->get(CommandBus::class);
        $bus->dispatch(new CreateAuthor(UserId::generate()->toString(), 'jef', 'correct horse battery'));
        $this->client->loginUser($container->get(UserProvider::class)->loadUserByIdentifier('jef'));

        $this->createBrand('Gibson');
        $this->createBrand('Fender');
    }

    public function testTheDashboardOffersToCreateAnInstrument(): void
    {
        $crawler = $this->client->request('GET', '/admin');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('#main-menu', 'Instruments');
        $link = $crawler->filter('.admin-shortcuts a')->reduce(static fn (Crawler $a): bool => 'Créer un instrument' === trim($a->text()));
        self::assertCount(1, $link);

        $this->client->click($link->link());
        self::assertResponseIsSuccessful();
        self::assertSelectorExists('form#new-Model-form input[name="Model[name]"]');
        // No min nor max: EasyAdmin would block the form without the message of the server.
        self::assertSelectorNotExists('input[name^="Model[production"][min], input[name^="Model[production"][max]');
    }

    public function testTheFormOffersTheBrandsAndTheTypesInOrder(): void
    {
        $crawler = $this->client->request('GET', '/admin/model/new');

        $brands = $crawler->filter('select[name="Model[brandId]"] option')->each(static fn (Crawler $option): string => trim($option->text()));
        self::assertSame(['Choisissez une marque', 'Fender', 'Gibson'], $brands);

        $types = $crawler->filter('select[name="Model[instrumentType]"] option')->each(static fn (Crawler $option): string => trim($option->text()));
        self::assertSame(['Choisissez un type', 'Guitare électrique', 'Guitare acoustique', 'Basse', 'Batterie', 'Clavier', 'Autre'], $types);
    }

    public function testTwoBrandsOfTheSameNameAreToldApartInTheChoices(): void
    {
        $this->createBrand('Fender');

        $crawler = $this->client->request('GET', '/admin/model/new');

        $brands = $crawler->filter('select[name="Model[brandId]"] option')->each(static fn (Crawler $option): string => trim($option->text()));
        self::assertSame(['Choisissez une marque', 'Fender (fender)', 'Fender (fender-2)', 'Gibson'], $brands);
    }

    public function testCreatesADraftListedWithItsBrandTypePeriodAndBadge(): void
    {
        $this->createModel('Les Paul', 'Gibson', article: '<div>Goldtop<script>alert(1)</script></div>');

        self::assertResponseRedirects();
        $crawler = $this->client->followRedirect();
        self::assertResponseIsSuccessful();
        $row = $this->rowOf($crawler, 'Gibson Les Paul');
        self::assertCount(1, $row);
        self::assertSame('Guitare électrique', trim($row->filter('td[data-column="instrumentType"]')->text()));
        self::assertSame('depuis 1952', trim($row->filter('td[data-column="productionStartYear"]')->text()));
        self::assertSame('Brouillon', trim($row->filter('.badge-status')->text()));

        $model = $this->model('Les Paul');
        self::assertSame('gibson-les-paul', $model->slug()->toString());
        self::assertFalse($model->isPublished());
        self::assertSame('<div>Goldtop</div>', $model->article());
    }

    public function testANameWithMarkupIsEscapedInTheListAndTheEditPageTitle(): void
    {
        $this->createBrand('<b>Evil</b>');
        $this->createModel('<img src=x onerror=alert(1)> Paul', '<b>Evil</b>');

        $crawler = $this->client->request('GET', '/admin/model');
        self::assertCount(0, $crawler->filter('tbody img[onerror], tbody b'));
        self::assertCount(1, $this->rowOf($crawler, '<b>Evil</b> <img src=x onerror=alert(1)> Paul'));

        $crawler = $this->client->request('GET', $this->editUrl('<img src=x onerror=alert(1)> Paul'));
        self::assertCount(0, $crawler->filter('h1 img[onerror], h1 b'));
        self::assertSelectorTextContains('h1', 'Instrument « <b>Evil</b> <img src=x onerror=alert(1)> Paul »');
    }

    public function testAPeriodOfOneYearIsShownAsThatYear(): void
    {
        $this->createModel('Les Paul', 'Gibson', start: 1958, end: 1958);

        $crawler = $this->client->request('GET', '/admin/model');

        self::assertSame('1958', trim($this->rowOf($crawler, 'Gibson Les Paul')->filter('td[data-column="productionStartYear"]')->text()));
    }

    public function testAnAnonymousVisitorIsSentToTheLoginPage(): void
    {
        $this->client->request('GET', '/logout');
        $this->client->restart();

        $this->client->request('GET', '/admin/model');

        self::assertResponseRedirects();
        self::assertStringContainsString('/login', (string) $this->client->getResponse()->headers->get('Location'));
    }

    public function testASecondModelOfTheSameBrandAndNameGetsANumericSuffix(): void
    {
        $this->createModel('Les Paul', 'Gibson');
        $this->createModel('les paul', 'Gibson');

        $slugs = self::getContainer()->get(Connection::class)->fetchFirstColumn('SELECT slug FROM model ORDER BY slug');
        self::assertSame(['gibson-les-paul', 'gibson-les-paul-2'], $slugs);
    }

    public function testAnInvalidNameIsShownUnderTheFieldAndTheInputIsKept(): void
    {
        $crawler = $this->createModel('!!!', 'Gibson', article: '<div>Gardé</div>');

        self::assertResponseStatusCodeSame(422);
        self::assertStringContainsString('Le nom doit contenir au moins une lettre ou un chiffre.', $this->fieldGroup($crawler, 'name')->text());
        self::assertSame('!!!', $crawler->filter('input[name="Model[name]"]')->attr('value'));
        self::assertSame('<div>Gardé</div>', $crawler->filter('textarea[name="Model[article]"]')->text());
        self::assertSame(0, $this->modelCount());
    }

    public function testAMissingBrandTypeOrStartYearIsShownUnderItsField(): void
    {
        $crawler = $this->client->request('GET', '/admin/model/new');
        $form = $crawler->filter('form#new-Model-form')->form();
        $form->setValues(['Model[name]' => 'Les Paul']);
        $crawler = $this->client->submit($form);

        self::assertResponseStatusCodeSame(422);
        self::assertStringContainsString('Choisissez la marque de l\'instrument.', $this->fieldGroup($crawler, 'brandId')->text());
        self::assertSame(0, $this->modelCount());

        $form = $crawler->filter('form#new-Model-form')->form();
        $form->setValues(['Model[brandId]' => $this->brandId('Gibson')]);
        $crawler = $this->client->submit($form);
        self::assertStringContainsString('Choisissez le type d\'instrument.', $this->fieldGroup($crawler, 'instrumentType')->text());

        $form = $crawler->filter('form#new-Model-form')->form();
        $form->setValues(['Model[instrumentType]' => 'basse']);
        $crawler = $this->client->submit($form);
        self::assertStringContainsString('Saisissez l\'année de début de production.', $this->fieldGroup($crawler, 'productionStartYear')->text());
        self::assertSame(0, $this->modelCount());
    }

    public function testANameAndAPeriodRefusedTogetherAreShownAtOnce(): void
    {
        $crawler = $this->createModel('!!!', 'Gibson', start: 1849);

        self::assertResponseStatusCodeSame(422);
        self::assertStringContainsString('au moins une lettre ou un chiffre', $this->fieldGroup($crawler, 'name')->text());
        self::assertStringContainsString('entre 1850 et', $this->fieldGroup($crawler, 'productionStartYear')->text());
        self::assertSame('true', $crawler->filter('input[name="Model[name]"]')->attr('aria-invalid'));
        self::assertSame('true', $crawler->filter('input[name="Model[productionStartYear]"]')->attr('aria-invalid'));
    }

    public function testAnInvalidPeriodIsShownUnderItsField(): void
    {
        $crawler = $this->createModel('Les Paul', 'Gibson', start: 1960, end: 1958);
        self::assertResponseStatusCodeSame(422);
        self::assertStringContainsString('L\'année de fin précède l\'année de début.', $this->fieldGroup($crawler, 'productionEndYear')->text());

        $crawler = $this->createModel('Les Paul', 'Gibson', start: 1800);
        self::assertStringContainsString('Saisissez une année entre 1850 et', $this->fieldGroup($crawler, 'productionStartYear')->text());

        $crawler = $this->createModel('Les Paul', 'Gibson', start: 1952, end: 1800);
        self::assertStringContainsString('Saisissez une année entre 1850 et', $this->fieldGroup($crawler, 'productionEndYear')->text());
        self::assertStringNotContainsString('Saisissez une année', $this->fieldGroup($crawler, 'productionStartYear')->text());

        self::assertSame(0, $this->modelCount());
    }

    public function testABrandDeletedMeanwhileIsShownUnderTheBrandField(): void
    {
        $crawler = $this->client->request('GET', '/admin/model/new');
        $form = $crawler->filter('form#new-Model-form')->form();
        $form->setValues([
            'Model[name]' => 'Stratocaster',
            'Model[brandId]' => $this->brandId('Fender'),
            'Model[instrumentType]' => 'guitare-electrique',
            'Model[productionStartYear]' => '1954',
        ]);
        self::getContainer()->get(Connection::class)->executeStatement("DELETE FROM brand WHERE name = 'Fender'");

        $crawler = $this->client->submit($form);

        self::assertResponseStatusCodeSame(422);
        // The choices are read again on submit: the deleted brand is no longer one of them.
        self::assertStringContainsString('Le choix sélectionné est invalide.', $this->fieldGroup($crawler, 'brandId')->text());
        self::assertSame(0, $this->modelCount());
    }

    public function testTheRecordShowsItsStatusItsArticleAndItsAppearances(): void
    {
        $this->createModel('Les Paul', 'Gibson', article: '<div>Goldtop</div>');

        $crawler = $this->client->request('GET', $this->editUrl('Les Paul'));

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', 'Instrument « Gibson Les Paul »');
        self::assertSame('Brouillon', trim($crawler->filter('h1 .badge-status')->text()));
        self::assertSelectorNotExists('input[name="Model[name]"]');
        self::assertSame('<div>Goldtop</div>', $crawler->filter('textarea[name="Model[article]"]')->text());
        /** @var array{blockAttributes: array<string, array{tagName: string}>} $trixConfig */
        $trixConfig = json_decode((string) $crawler->filter('textarea[name="Model[article]"]')->attr('data-trix-editor-config'), true, flags: \JSON_THROW_ON_ERROR);
        self::assertSame(['heading2', 'heading3'], array_keys($trixConfig['blockAttributes']));
        self::assertSelectorTextContains('.admin-record-section h2', 'Apparitions');
        self::assertSelectorTextContains('.admin-record-section', 'Aucune apparition pour l\'instant.');
    }

    public function testTheEditFormChangesEverythingButTheName(): void
    {
        $this->createModel('Les Paul', 'Gibson');
        $crawler = $this->client->request('GET', $this->editUrl('Les Paul'));

        $form = $crawler->filter('form#edit-Model-form')->form();
        $form->setValues([
            'Model[brandId]' => $this->brandId('Fender'),
            'Model[instrumentType]' => 'basse',
            'Model[productionStartYear]' => '1958',
            'Model[productionEndYear]' => '1960',
            'Model[article]' => '<div>Après</div>',
        ]);
        $this->client->submit($form);

        self::assertResponseRedirects();
        $model = $this->model('Les Paul');
        self::assertSame($this->brandId('Fender'), $model->brandId()->toString());
        self::assertSame('basse', $model->instrumentType()->value);
        self::assertSame(1960, $model->productionPeriod()->endYear());
        self::assertSame('<div>Après</div>', $model->article());
        self::assertSame('gibson-les-paul', $model->slug()->toString());

        $crawler = $this->client->request('GET', '/admin/model');
        self::assertSame('1958–1960', trim($this->rowOf($crawler, 'Fender Les Paul')->filter('td[data-column="productionStartYear"]')->text()));
    }

    public function testARefusedEditShowsTheReasonUnderTheFieldAndKeepsTheInput(): void
    {
        $this->createModel('Les Paul', 'Gibson');
        $crawler = $this->client->request('GET', $this->editUrl('Les Paul'));

        $form = $crawler->filter('form#edit-Model-form')->form();
        $form->setValues([
            'Model[productionStartYear]' => '1960',
            'Model[productionEndYear]' => '1958',
            'Model[article]' => '<div>Gardé</div>',
        ]);
        $crawler = $this->client->submit($form);

        self::assertResponseStatusCodeSame(422);
        self::assertStringContainsString('L\'année de fin précède l\'année de début.', $this->fieldGroup($crawler, 'productionEndYear')->text());
        self::assertSame('<div>Gardé</div>', $crawler->filter('textarea[name="Model[article]"]')->text());
        $model = $this->model('Les Paul');
        self::assertSame(1952, $model->productionPeriod()->startYear());
        self::assertSame('', $model->article());
    }

    public function testPublishesThenUnpublishesAndKeepsTheFirstPublicationDate(): void
    {
        $this->createModel('Les Paul', 'Gibson');
        $crawler = $this->client->followRedirect();

        $this->client->submit($this->actionForm($crawler, 'Gibson Les Paul', 'publish'));
        self::assertResponseRedirects('http://localhost/admin/model');
        $crawler = $this->client->followRedirect();
        self::assertSame('Publié', trim($this->rowOf($crawler, 'Gibson Les Paul')->filter('.badge-status')->text()));
        $firstPublishedAt = $this->model('Les Paul')->firstPublishedAt();
        self::assertNotNull($firstPublishedAt);

        $this->client->submit($this->actionForm($crawler, 'Gibson Les Paul', 'unpublish'));
        $crawler = $this->client->followRedirect();
        self::assertSame('Brouillon', trim($this->rowOf($crawler, 'Gibson Les Paul')->filter('.badge-status')->text()));
        self::assertEquals($firstPublishedAt, $this->model('Les Paul')->firstPublishedAt());
    }

    public function testAReplayedPublicationChangesNothingAndSaysSo(): void
    {
        $this->createModel('Les Paul', 'Gibson');
        $crawler = $this->client->followRedirect();
        $form = $this->actionForm($crawler, 'Gibson Les Paul', 'publish');

        $this->client->submit($form);
        $this->client->request('GET', '/admin/model');
        $this->client->submit($form);

        $crawler = $this->client->followRedirect();
        self::assertStringContainsString('Le statut de cet instrument a déjà changé.', $crawler->filter('.alert')->text());
    }

    public function testAnActionCannotBeTriggeredWithGetNorFromAnotherOrigin(): void
    {
        $this->createModel('Les Paul', 'Gibson');
        $url = '/admin/model/'.$this->model('Les Paul')->id().'/publish';

        $this->client->request('GET', $url);
        self::assertResponseStatusCodeSame(405);

        $this->client->request('POST', $url, server: ['HTTP_ORIGIN' => 'https://evil.localhost']);
        self::assertResponseStatusCodeSame(403);

        self::assertFalse($this->model('Les Paul')->isPublished());
    }

    public function testDeletesAModel(): void
    {
        $this->createModel('Les Paul', 'Gibson');
        $id = $this->model('Les Paul')->id();
        $crawler = $this->client->request('GET', '/admin/model');

        $token = $crawler->filter('input[name="token"]')->attr('value');
        $this->client->request('POST', '/admin/model/'.$id.'/delete', ['token' => $token]);

        self::assertResponseRedirects();
        self::assertSame(0, $this->modelCount());
    }

    public function testAModelWithAppearancesIsNotDeletedAndTheReasonIsShown(): void
    {
        $this->createModel('Les Paul', 'Gibson');
        $id = $this->model('Les Paul')->id();
        $crawler = $this->client->request('GET', '/admin/model');
        $token = $crawler->filter('input[name="token"]')->attr('value');

        // Appearances come with story 1.7: the port answers "yes" for this model.
        $this->client->disableReboot();
        self::getContainer()->set(DoctrineModelAppearances::class, new StubModelAppearances($id));

        $this->client->request('POST', '/admin/model/'.$id.'/delete', ['token' => $token]);
        $crawler = $this->client->followRedirect();

        self::assertStringContainsString('Cet instrument a des apparitions.', $crawler->filter('.alert')->text());
        self::assertSame(1, $this->modelCount());
    }

    public function testTheListIsSortedByBrandThenByName(): void
    {
        $this->createBrand('Épiphone');
        $this->createModel('Stratocaster', 'Fender');
        $this->createModel('SG', 'Gibson');
        $this->createModel('Casino', 'Épiphone');
        $this->createModel('Jazz Bass', 'Fender', type: 'basse');

        $crawler = $this->client->request('GET', '/admin/model');

        $names = $crawler->filter('tbody tr td[data-column="name"]')->each(static fn (Crawler $cell): string => trim($cell->text()));
        self::assertSame(['Épiphone Casino', 'Fender Jazz Bass', 'Fender Stratocaster', 'Gibson SG'], $names);
    }

    public function testThereIsNoBatchDeleteNorDetailPage(): void
    {
        $this->createModel('Les Paul', 'Gibson');

        $crawler = $this->client->request('GET', '/admin/model');
        self::assertCount(0, $crawler->filter('[data-action-name="batchDelete"]'));
        self::assertCount(0, $crawler->filter('a[href$="/admin/model/'.$this->model('Les Paul')->id().'"]'));
    }

    private function createBrand(string $name): void
    {
        self::getContainer()->get(CommandBus::class)->dispatch(new CreateBrand(BrandId::generate()->toString(), $name));
    }

    private function createModel(
        string $name,
        string $brand,
        string $type = 'guitare-electrique',
        int $start = 1952,
        ?int $end = null,
        string $article = '',
    ): Crawler {
        $crawler = $this->client->request('GET', '/admin/model/new');
        $form = $crawler->filter('form#new-Model-form')->form();
        $form->setValues([
            'Model[name]' => $name,
            'Model[brandId]' => $this->brandId($brand),
            'Model[instrumentType]' => $type,
            'Model[productionStartYear]' => (string) $start,
            'Model[productionEndYear]' => null === $end ? '' : (string) $end,
            'Model[article]' => $article,
        ]);

        return $this->client->submit($form);
    }

    private function brandId(string $name): string
    {
        $id = self::getContainer()->get(Connection::class)->fetchOne('SELECT id FROM brand WHERE name = :name ORDER BY slug LIMIT 1', ['name' => $name]);
        self::assertIsString($id);

        return $id;
    }

    private function model(string $name): Model
    {
        $entityManager = self::getContainer()->get(EntityManagerInterface::class);
        $entityManager->clear();

        $model = $entityManager->getRepository(Model::class)->findOneBy(['name' => $name]);
        self::assertInstanceOf(Model::class, $model);

        return $model;
    }

    private function modelCount(): int
    {
        $count = self::getContainer()->get(Connection::class)->fetchOne('SELECT COUNT(*) FROM model');
        self::assertIsInt($count);

        return $count;
    }

    private function editUrl(string $name): string
    {
        return '/admin/model/'.$this->model($name)->id().'/edit';
    }

    /**
     * The form group of a field, with its label, its widget and its errors.
     */
    private function fieldGroup(Crawler $crawler, string $field): Crawler
    {
        return $crawler->filter(\sprintf('[name="Model[%s]"]', $field))->closest('.form-group') ?? new Crawler();
    }

    private function rowOf(Crawler $crawler, string $fullName): Crawler
    {
        return $crawler->filter('tbody tr')->reduce(
            static fn (Crawler $row): bool => trim($row->filter('td[data-column="name"]')->text()) === $fullName,
        );
    }

    private function actionForm(Crawler $crawler, string $fullName, string $action): Form
    {
        return $this->rowOf($crawler, $fullName)->filter(\sprintf('form[action$="/%s"]', $action))->form();
    }
}
