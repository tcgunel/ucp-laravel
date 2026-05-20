<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\DTO;

use Tcgunel\Ucp\Support\Arr;

/**
 * A fulfilment channel for some of a session's line items — shipping to an
 * address, pickup, or digital delivery — and the groups within it.
 */
final readonly class FulfillmentMethod
{
    public const SHIPPING = 'shipping';

    public const PICKUP = 'pickup';

    public const DIGITAL = 'digital';

    /**
     * @param  list<string>  $lineItemIds
     * @param  list<FulfillmentGroup>  $groups
     */
    public function __construct(
        public string $type,
        public array $lineItemIds = [],
        public array $groups = [],
        public ?string $selectedDestinationId = null,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Arr::pruneNull([
            'type' => $this->type,
            'line_item_ids' => $this->lineItemIds,
            'groups' => array_map(
                static fn (FulfillmentGroup $group): array => $group->toArray(),
                $this->groups,
            ),
            'selected_destination_id' => $this->selectedDestinationId,
        ]);
    }
}
