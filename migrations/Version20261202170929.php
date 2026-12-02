<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Models of the catalog and the instrument_type reference list (story 1.5).
 *
 * The slugs of the types are constants (AD-10), the values of App\Catalog\Domain\Model\InstrumentType:
 * a new type, or a renamed one, is a new migration. The name sorts with the French ICU collation.
 */
final class Version20261202170929 extends AbstractMigration
{
    /** In display order. */
    private const array INSTRUMENT_TYPES = ['guitare-electrique', 'guitare-acoustique', 'basse', 'batterie', 'clavier', 'autre'];

    public function getDescription(): string
    {
        return 'Create the instrument_type reference list and the model table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE instrument_type (slug VARCHAR(40) NOT NULL, position SMALLINT NOT NULL, PRIMARY KEY (slug))');
        foreach (self::INSTRUMENT_TYPES as $index => $slug) {
            $this->addSql('INSERT INTO instrument_type (slug, position) VALUES (:slug, :position)', ['slug' => $slug, 'position' => $index + 1]);
        }

        $this->addSql('CREATE TABLE model (brand_id UUID NOT NULL, name VARCHAR(150) NOT NULL COLLATE "fr-x-icu", slug VARCHAR(160) NOT NULL, instrument_type VARCHAR(40) NOT NULL, production_start_year SMALLINT NOT NULL, production_end_year SMALLINT DEFAULT NULL, article TEXT NOT NULL, status VARCHAR(20) NOT NULL, first_published_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, id UUID NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_D79572D9989D9B62 ON model (slug)');
        $this->addSql('CREATE INDEX idx_model_brand ON model (brand_id)');
        $this->addSql('CREATE INDEX idx_model_instrument_type ON model (instrument_type)');
        // No cascade: a brand with models is refused by DeleteBrand (AD-6), and the database refuses it too.
        $this->addSql('ALTER TABLE model ADD CONSTRAINT fk_model_brand FOREIGN KEY (brand_id) REFERENCES brand (id)');
        $this->addSql('ALTER TABLE model ADD CONSTRAINT fk_model_instrument_type FOREIGN KEY (instrument_type) REFERENCES instrument_type (slug)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE model');
        $this->addSql('DROP TABLE instrument_type');
    }
}
