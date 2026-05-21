<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\DTO;

use Tcgunel\Ucp\Enums\OrderLineItemStatus;

/**
 * A line of a completed order, carrying its own fulfilment status.
 */
final readonly class OrderLineItem
{
    /**
     * @param  list<Total>  $totals
     */
    public function __construct(
        public string $id,
        public ItemRef $item,
        public int $quantity,
        public OrderLineItemStatus $status,
        public array $totals = [],
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'item' => $this->item->toArray(),
            'quantity' => $this->quantity,
            'status' => $this->status->value,
            'totals' => array_map(
                static fn (Total $total): array => $total->toArray(),
                $this->totals,
            ),
        ];
    }
}
