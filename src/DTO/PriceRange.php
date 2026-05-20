<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\DTO;

/**
 * The minimum and maximum price across a product's variants.
 */
final readonly class PriceRange
{
    public function __construct(
        public Money $min,
        public Money $max,
    ) {}

    /**
     * Build a range where every variant shares the same price.
     */
    public static function uniform(Money $price): self
    {
        return new self($price, $price);
    }

    /**
     * @return array{min: array{amount: int, currency: string}, max: array{amount: int, currency: string}}
     */
    public function toArray(): array
    {
        return [
            'min' => $this->min->toArray(),
            'max' => $this->max->toArray(),
        ];
    }
}
