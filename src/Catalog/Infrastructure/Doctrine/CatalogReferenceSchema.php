<?php

declare(strict_types=1);

namespace App\Catalog\Infrastructure\Doctrine;

use Doctrine\Bundle\DoctrineBundle\Attribute\AsDoctrineListener;
use Doctrine\DBAL\Schema\Column;
use Doctrine\DBAL\Schema\ForeignKeyConstraint;
use Doctrine\DBAL\Schema\PrimaryKeyConstraint;
use Doctrine\DBAL\Schema\Table;
use Doctrine\DBAL\Schema\TableEditor;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Tools\Event\GenerateSchemaEventArgs;
use Doctrine\ORM\Tools\ToolEvents;

/**
 * Adds to the schema of the mapping what the mapping cannot say, so that the migrations diff
 * and schema:validate agree with the database:
 *
 * - the instrument_type reference list (AD-10), whose rows the migrations write;
 * - the foreign keys between aggregates, which reference each other by id only (AD-3):
 *   model to brand and to instrument_type, song to artist (its performer).
 *
 * Each part is added once, when its tables are in the schema and it is not there yet.
 */
#[AsDoctrineListener(event: ToolEvents::postGenerateSchema)]
final class CatalogReferenceSchema
{
    public function postGenerateSchema(GenerateSchemaEventArgs $args): void
    {
        $schema = $args->getSchema();
        $completeModel = $schema->hasTable('model') && $schema->hasTable('brand') && !$schema->hasTable('instrument_type');
        $completeSong = $schema->hasTable('song') && $schema->hasTable('artist') && !$schema->getTable('song')->hasForeignKey('fk_song_performer');
        if (!$completeModel && !$completeSong) {
            return;
        }

        $editor = $schema->edit();

        if ($completeModel) {
            $editor
                ->addTable(self::instrumentTypeTable())
                ->modifyTableByUnquotedName('model', static function (TableEditor $model): void {
                    $model
                        ->addForeignKeyConstraint(self::foreignKey('fk_model_brand', 'brand_id', 'brand', 'id'))
                        ->addForeignKeyConstraint(self::foreignKey('fk_model_instrument_type', 'instrument_type', 'instrument_type', 'slug'));
                });
        }

        if ($completeSong) {
            $editor->modifyTableByUnquotedName('song', static function (TableEditor $song): void {
                $song->addForeignKeyConstraint(self::foreignKey('fk_song_performer', 'performer_id', 'artist', 'id'));
            });
        }

        $args->setSchema($editor->create());
    }

    private static function instrumentTypeTable(): Table
    {
        return Table::editor()
            ->setUnquotedName('instrument_type')
            ->setColumns(
                Column::editor()->setUnquotedName('slug')->setTypeName(Types::STRING)->setLength(40)->setNotNull(true)->create(),
                Column::editor()->setUnquotedName('position')->setTypeName(Types::SMALLINT)->setNotNull(true)->create(),
            )
            ->setPrimaryKeyConstraint(PrimaryKeyConstraint::editor()->setUnquotedColumnNames('slug')->create())
            ->create();
    }

    /**
     * @param non-empty-string $name
     * @param non-empty-string $column
     * @param non-empty-string $referencedTable
     * @param non-empty-string $referencedColumn
     */
    private static function foreignKey(string $name, string $column, string $referencedTable, string $referencedColumn): ForeignKeyConstraint
    {
        return ForeignKeyConstraint::editor()
            ->setUnquotedName($name)
            ->setUnquotedReferencingColumnNames($column)
            ->setUnquotedReferencedTableName($referencedTable)
            ->setUnquotedReferencedColumnNames($referencedColumn)
            ->create();
    }
}
