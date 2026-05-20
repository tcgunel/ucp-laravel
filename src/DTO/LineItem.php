<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\DTO;

/**
 * A resolved line in a cart or checkout session: a product reference, a
 * quantity, and the line's own cost breakdown.
 */
final readonly class LineItem
{
    /**
     * @param  list<Total>  $totals
     */
    public function __construct(
        public string $id,
        public ItemRef $item,
        public int $quantity,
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
            'totals' => array_map(
                static fn (Total $total): array => $total->toArray(),
                $this->totals,
            ),
        ];
    }
}
