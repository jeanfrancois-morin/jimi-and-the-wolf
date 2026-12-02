<?php

declare(strict_types=1);

namespace App\Catalog\Domain\Model;

/**
 * A model heard in appearances cannot be deleted (AD-6).
 */
final class ModelHasAppearances extends \DomainException
{
    public static function model(ModelId $id): self
    {
        return new self(\sprintf('The model "%s" has appearances: it cannot be deleted.', $id));
    }
}
