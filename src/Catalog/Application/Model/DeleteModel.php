<?php

declare(strict_types=1);

namespace App\Catalog\Application\Model;

final readonly class DeleteModel
{
    public function __construct(public string $modelId)
    {
    }
}
