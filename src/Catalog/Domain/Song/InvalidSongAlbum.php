<?php

declare(strict_types=1);

namespace App\Catalog\Domain\Song;

use App\Catalog\Domain\Naming\InvalidRecordName;

/**
 * The album of a song breaks a rule of RecordName. The code is the one of InvalidRecordName
 * (TOO_LONG, FORBIDDEN_CHARACTER, NO_LETTER_OR_DIGIT): the cause, for the message shown under the field.
 */
final class InvalidSongAlbum extends \InvalidArgumentException
{
    public static function because(InvalidRecordName $cause): self
    {
        return new self('The album: '.$cause->getMessage(), $cause->getCode(), $cause);
    }
}
