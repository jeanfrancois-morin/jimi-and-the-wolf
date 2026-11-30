<?php

declare(strict_types=1);

namespace App\Catalog\Infrastructure\Workflow;

use App\Catalog\Application\Editorial\EditorialWorkflow;
use App\Catalog\Domain\Editorial\Publishable;
use App\Catalog\Domain\Editorial\TransitionNotAllowed;
use Symfony\Component\DependencyInjection\Attribute\Target;
use Symfony\Component\Workflow\Exception\NotEnabledTransitionException;
use Symfony\Component\Workflow\WorkflowInterface;

/**
 * The "editorial_status" state machine of config/packages/workflow.yaml (AD-8).
 */
final readonly class SymfonyEditorialWorkflow implements EditorialWorkflow
{
    public function __construct(
        #[Target('editorial_status')]
        private WorkflowInterface $workflow,
    ) {
    }

    public function publish(Publishable $subject): void
    {
        $this->apply($subject, 'publish');
    }

    public function unpublish(Publishable $subject): void
    {
        $this->apply($subject, 'unpublish');
    }

    private function apply(Publishable $subject, string $transition): void
    {
        try {
            $this->workflow->apply($subject, $transition);
        } catch (NotEnabledTransitionException) {
            throw TransitionNotAllowed::from($subject->editorialStatus(), $transition);
        }
    }
}
