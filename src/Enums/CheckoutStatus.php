<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\Enums;

/**
 * The lifecycle states of a UCP checkout session.
 *
 * @see https://ucp.dev/2026-04-08/specification/checkout/
 */
enum CheckoutStatus: string
{
    /** Created, but still missing information required to complete. */
    case Incomplete = 'incomplete';

    /** Completion needs an out-of-band step (e.g. manual review). */
    case RequiresEscalation = 'requires_escalation';

    /** All requirements are met; the session may be completed. */
    case ReadyForComplete = 'ready_for_complete';

    /** Completion is under way (e.g. payment is being captured). */
    case CompleteInProgress = 'complete_in_progress';

    /** The session completed and produced an order. */
    case Completed = 'completed';

    /** The session was canceled and can no longer be completed. */
    case Canceled = 'canceled';

    /** Whether the session has reached a state it can never leave. */
    public function isTerminal(): bool
    {
        return $this === self::Completed || $this === self::Canceled;
    }
}
