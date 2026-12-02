<?php

declare(strict_types=1);

namespace App\Catalog\Domain\Model;

final class ModelNotFound extends \DomainException
{
    public static function id(ModelId $id): self
    {
        return new self(\sprintf('No model has the id "%s".', $id));
    }
}
