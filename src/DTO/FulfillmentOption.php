<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\DTO;

use Tcgunel\Ucp\Support\Arr;

/**
 * A single way to fulfil a group of line items — a shipping speed, a pickup
 * location — with its cost and estimated timing.
 */
final readonly class FulfillmentOption
{
    /**
     * @param  list<Total>  $totals
     */
    public function __construct(
        public string $id,
        public string $title,
        public array $totals = [],
        public ?string $description = null,
        public ?string $carrier = null,
        public ?string $earliestFulfillmentTime = null,
        public ?string $latestFulfillmentTime = null,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = Arr::pruneNull([
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'carrier' => $this->carrier,
            'earliest_fulfillment_time' => $this->earliestFulfillmentTime,
            'latest_fulfillment_time' => $this->latestFulfillmentTime,
        ]);

        $data['totals'] = array_map(
            static fn (Total $total): array => $total->toArray(),
            $this->totals,
        );

        return $data;
    }
}
