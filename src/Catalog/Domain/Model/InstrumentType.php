<?php

declare(strict_types=1);

namespace App\Catalog\Domain\Model;

/**
 * Reference list of the families of models (AD-10). The values are constant slugs, used in the
 * public filter (/instruments?type=basse); the migration that fills the instrument_type table
 * versions them. The cases are in display order. Labels live in the translations.
 */
enum InstrumentType: string
{
    case ElectricGuitar = 'guitare-electrique';
    case AcousticGuitar = 'guitare-acoustique';
    case Bass = 'basse';
    case Drums = 'batterie';
    case Keyboard = 'clavier';
    case Other = 'autre';

    /**
     * @throws UnknownInstrumentType
     */
    public static function fromSlug(string $slug): self
    {
        return self::tryFrom($slug) ?? throw UnknownInstrumentType::slug($slug);
    }
}
