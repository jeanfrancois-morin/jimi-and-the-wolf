<?php

declare(strict_types=1);

namespace App\Catalog\Infrastructure\Admin\Form;

use Symfony\Component\Form\DataMapperInterface;
use Symfony\Component\Form\FormInterface;

/**
 * Binds a back-office form to an immutable use case command (AD-6).
 *
 * The fields are filled from the public properties of the command of the same name; on submit,
 * a new command is built from the values of the mapped, enabled fields.
 */
final readonly class CommandDataMapper implements DataMapperInterface
{
    /**
     * @param \Closure(array<string, mixed>): object $buildCommand
     */
    public function __construct(private \Closure $buildCommand)
    {
    }

    /**
     * @param \Traversable<FormInterface<mixed>> $forms
     */
    public function mapDataToForms(mixed $viewData, \Traversable $forms): void
    {
        if (!\is_object($viewData)) {
            return;
        }

        $properties = get_object_vars($viewData);

        foreach ($forms as $form) {
            if ($form->getConfig()->getMapped() && \array_key_exists($form->getName(), $properties)) {
                $form->setData($properties[$form->getName()]);
            }
        }
    }

    /**
     * @param \Traversable<FormInterface<mixed>> $forms
     */
    public function mapFormsToData(\Traversable $forms, mixed &$viewData): void
    {
        $values = [];

        foreach ($forms as $form) {
            if ($form->getConfig()->getMapped() && !$form->isDisabled()) {
                $values[$form->getName()] = $form->getData();
            }
        }

        $viewData = ($this->buildCommand)($values);
    }
}
