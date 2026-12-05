<?php

declare(strict_types=1);

namespace App\Catalog\Domain\Slug;

/**
 * A slug is unique within the records of one type (AD-10). Each type of record adds its case.
 */
enum SlugScope: string
{
    case Brand = 'brand';
    case Model = 'model';
    case Artist = 'artist';
    case Song = 'song';
}
