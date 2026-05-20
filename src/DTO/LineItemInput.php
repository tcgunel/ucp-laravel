<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\DTO;

/**
 * A requested line item, parsed from a cart or checkout create/update body.
 * `lineItemId` is set when an agent updates an existing line; it is null when
 * adding a new one.
 */
final readonly class LineItemInput
{
    public function __construct(
        public string $itemId,
        public int $quantity,
        public ?string $lineItemId = null,
    ) {}
}
