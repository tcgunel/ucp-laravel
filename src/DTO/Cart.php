<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\DTO;

use Tcgunel\Ucp\Support\Arr;

/**
 * A UCP cart session — a basket the shopper is still building, before
 * purchase intent. Maps onto the dev.ucp.shopping.cart schema.
 */
final readonly class Cart
{
    /**
     * @param  list<LineItem>  $lineItems
     * @param  list<Total>  $totals
     * @param  list<SessionMessage>  $messages
     * @param  list<SessionLink>  $links
     */
    public function __construct(
        public string $id,
        public string $currency,
        public array $lineItems = [],
        public array $totals = [],
        public ?Buyer $buyer = null,
        public ?Discounts $discounts = null,
        public array $messages = [],
        public array $links = [],
        public ?string $continueUrl = null,
        public ?string $expiresAt = null,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Arr::pruneNull([
            'id' => $this->id,
            'currency' => $this->currency,
            'line_items' => array_map(
                static fn (LineItem $lineItem): array => $lineItem->toArray(),
                $this->lineItems,
            ),
            'totals' => array_map(
                static fn (Total $total): array => $total->toArray(),
                $this->totals,
            ),
            'buyer' => $this->buyer?->toArray(),
            'discounts' => $this->discounts?->toArray(),
            'messages' => $this->messages === [] ? null : array_map(
                static fn (SessionMessage $message): array => $message->toArray(),
                $this->messages,
            ),
            'links' => $this->links === [] ? null : array_map(
                static fn (SessionLink $link): array => $link->toArray(),
                $this->links,
            ),
            'continue_url' => $this->continueUrl,
            'expires_at' => $this->expiresAt,
        ]);
    }
}
