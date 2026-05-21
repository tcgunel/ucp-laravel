<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\DTO;

use Tcgunel\Ucp\Support\Arr;

/**
 * A completed order — the result of a checkout session. Maps onto the
 * dev.ucp.shopping.order schema. Returned by `GET /orders/{id}` and pushed to
 * agents as order-lifecycle webhooks.
 */
final readonly class Order
{
    /**
     * @param  list<OrderLineItem>  $lineItems
     * @param  list<Total>  $totals
     */
    public function __construct(
        public string $id,
        public string $checkoutId,
        public string $permalinkUrl,
        public string $currency,
        public array $lineItems = [],
        public array $totals = [],
        public ?Fulfillment $fulfillment = null,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Arr::pruneNull([
            'id' => $this->id,
            'checkout_id' => $this->checkoutId,
            'permalink_url' => $this->permalinkUrl,
            'currency' => $this->currency,
            'line_items' => array_map(
                static fn (OrderLineItem $lineItem): array => $lineItem->toArray(),
                $this->lineItems,
            ),
            'totals' => array_map(
                static fn (Total $total): array => $total->toArray(),
                $this->totals,
            ),
            'fulfillment' => $this->fulfillment?->toArray(),
        ]);
    }
}
