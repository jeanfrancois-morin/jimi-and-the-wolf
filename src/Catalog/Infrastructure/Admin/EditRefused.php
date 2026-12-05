<?php

declare(strict_types=1);

namespace App\Catalog\Infrastructure\Admin;

use Symfony\Component\Form\FormInterface;

/**
 * The command of an edit form was refused, and its reason was added under a field of the form.
 *
 * @internal thrown by CommandCrudController::updateEntity(), caught by its edit()
 */
final class EditRefused extends \RuntimeException
{
    /**
     * @param FormInterface<mixed> $form
     */
    public function __construct(public readonly FormInterface $form, \Throwable $previous)
    {
        parent::__construct('The edit command was refused.', 0, $previous);
    }
}
