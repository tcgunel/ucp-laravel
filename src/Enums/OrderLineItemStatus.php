<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\Enums;

/**
 * The fulfilment state of a single order line item.
 *
 * @see https://ucp.dev/2026-04-08/specification/order/
 */
enum OrderLineItemStatus: string
{
    /** Not yet fulfilled. */
    case Processing = 'processing';

    /** Some, but not all, of the quantity has been fulfilled. */
    case Partial = 'partial';

    /** The full quantity has been fulfilled. */
    case Fulfilled = 'fulfilled';

    /** The line was removed from the order. */
    case Removed = 'removed';
}
