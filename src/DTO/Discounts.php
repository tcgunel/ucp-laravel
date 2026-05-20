<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\DTO;

/**
 * The `discounts` block of a cart or checkout session: the codes an agent
 * submitted, and the discounts the business actually applied.
 */
final readonly class Discounts
{
    /**
     * @param  list<string>  $codes
     * @param  list<AppliedDiscount>  $applied
     */
    public function __construct(
        public array $codes = [],
        public array $applied = [],
    ) {}

    public function isEmpty(): bool
    {
        return $this->codes === [] && $this->applied === [];
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'codes' => $this->codes,
            'applied' => array_map(
                static fn (AppliedDiscount $discount): array => $discount->toArray(),
                $this->applied,
            ),
        ];
    }
}
