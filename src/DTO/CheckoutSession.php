<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\DTO;

use Tcgunel\Ucp\Enums\CheckoutStatus;
use Tcgunel\Ucp\Support\Arr;

/**
 * A UCP checkout session — a basket with purchase intent, progressing
 * through its status lifecycle towards a completed order. Maps onto the
 * dev.ucp.shopping.checkout schema, with the discount, fulfillment, payment
 * and AP2 blocks contributed by their extensions.
 */
final readonly class CheckoutSession
{
    /**
     * @param  list<LineItem>  $lineItems
     * @param  list<Total>  $totals
     * @param  list<SessionMessage>  $messages
     * @param  list<SessionLink>  $links
     */
    public function __construct(
        public string $id,
        public CheckoutStatus $status,
        public string $currency,
        public array $lineItems = [],
        public array $totals = [],
        public ?Buyer $buyer = null,
        public ?Discounts $discounts = null,
        public ?Fulfillment $fulfillment = null,
        public ?PaymentConfig $payment = null,
        public array $messages = [],
        public array $links = [],
        public ?string $continueUrl = null,
        public ?string $expiresAt = null,
        public ?Order $order = null,
        public ?Ap2 $ap2 = null,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Arr::pruneNull([
            'id' => $this->id,
            'status' => $this->status->value,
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
            'fulfillment' => $this->fulfillment?->toArray(),
            'payment' => $this->payment?->toArray(),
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
            'order' => $this->order?->toArray(),
            'ap2' => $this->ap2?->toArray(),
        ]);
    }
}
