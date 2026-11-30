<?php

declare(strict_types=1);

namespace App\Identity\Domain;

/**
 * Attributes given to isGranted(): every access decision of the code names one of them (AD-7).
 */
final class Permission
{
    /** Use the back-office and the preview of drafts. */
    public const string BACK_OFFICE = 'identity.back_office';

    private function __construct()
    {
    }
}
