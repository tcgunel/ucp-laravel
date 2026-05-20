<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\DTO;

/**
 * The `fulfillment` block of a checkout session — how its line items will be
 * delivered. Contributed by the Fulfillment extension
 * (dev.ucp.shopping.fulfillment).
 */
final readonly class Fulfillment
{
    /**
     * @param  list<FulfillmentMethod>  $methods
     */
    public function __construct(
        public array $methods = [],
    ) {}

    public function isEmpty(): bool
    {
        return $this->methods === [];
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'methods' => array_map(
                static fn (FulfillmentMethod $method): array => $method->toArray(),
                $this->methods,
            ),
        ];
    }
}
