<?php

declare(strict_types=1);

namespace App\Catalog\Domain\Editorial;

/**
 * Places of the "editorial_status" workflow (AD-8). A record is born a draft.
 */
enum EditorialStatus: string
{
    case Draft = 'draft';
    case Published = 'published';
}
