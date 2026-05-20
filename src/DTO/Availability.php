<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\DTO;

/**
 * The purchasability of a variant, with an optional on-hand quantity.
 */
final readonly class Availability
{
    public const IN_STOCK = 'in_stock';

    public const OUT_OF_STOCK = 'out_of_stock';

    public const PREORDER = 'preorder';

    public function __construct(
        public string $state = self::IN_STOCK,
        public ?int $quantity = null,
    ) {}

    public static function inStock(?int $quantity = null): self
    {
        return new self(self::IN_STOCK, $quantity);
    }

    public static function outOfStock(): self
    {
        return new self(self::OUT_OF_STOCK, 0);
    }

    public function isAvailable(): bool
    {
        return $this->state !== self::OUT_OF_STOCK;
    }

    /**
     * @return array<string, int|string>
     */
    public function toArray(): array
    {
        $data = ['state' => $this->state];

        if ($this->quantity !== null) {
            $data['quantity'] = $this->quantity;
        }

        return $data;
    }
}
