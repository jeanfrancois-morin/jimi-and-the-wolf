<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Brands of the catalog (story 1.4). The name sorts with the French ICU collation.
 */
final class Version20261130202502 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create the brand table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE brand (id UUID NOT NULL, name VARCHAR(150) NOT NULL COLLATE "fr-x-icu", slug VARCHAR(160) NOT NULL, presentation TEXT NOT NULL, status VARCHAR(20) NOT NULL, first_published_at TIMESTAMP(0) WITHOUT TIME ZONE DEFAULT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_1C52F958989D9B62 ON brand (slug)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE brand');
    }
}
