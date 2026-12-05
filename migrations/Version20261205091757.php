<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Artists and songs of the catalog (story 1.6). Neither has a status nor an image (AD-8, AD-16).
 * The name of an artist and the title of a song sort with the French ICU collation.
 */
final class Version20261205091757 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create the artist and song tables';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE artist (name VARCHAR(150) NOT NULL COLLATE "fr-x-icu", slug VARCHAR(160) NOT NULL, id UUID NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_1599687989D9B62 ON artist (slug)');
        $this->addSql('CREATE TABLE song (title VARCHAR(150) NOT NULL COLLATE "fr-x-icu", slug VARCHAR(160) NOT NULL, performer_id UUID NOT NULL, year SMALLINT DEFAULT NULL, album VARCHAR(150) DEFAULT NULL, id UUID NOT NULL, PRIMARY KEY (id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_33EDEEA1989D9B62 ON song (slug)');
        $this->addSql('CREATE INDEX idx_song_performer ON song (performer_id)');
        // No cascade: an artist who performs songs is refused by DeleteArtist (AD-6), and the database refuses it too.
        $this->addSql('ALTER TABLE song ADD CONSTRAINT fk_song_performer FOREIGN KEY (performer_id) REFERENCES artist (id)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE song');
        $this->addSql('DROP TABLE artist');
    }
}
