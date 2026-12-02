<?php

declare(strict_types=1);

namespace App\Catalog\Application\Model;

final readonly class PublishModel
{
    public function __construct(public string $modelId)
    {
    }
}
