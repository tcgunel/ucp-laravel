<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\Tests\Unit;

use PHPUnit\Framework\TestCase;
use Tcgunel\Ucp\DTO\Availability;
use Tcgunel\Ucp\DTO\Money;
use Tcgunel\Ucp\DTO\PriceRange;
use Tcgunel\Ucp\DTO\Product;
use Tcgunel\Ucp\DTO\Variant;

final class DtoTest extends TestCase
{
    public function test_money_normalizes_currency_and_serializes(): void
    {
        $money = new Money(149_900, 'try');

        $this->assertSame('TRY', $money->currency);
        $this->assertSame(['amount' => 149900, 'currency' => 'TRY'], $money->toArray());
    }

    public function test_product_to_array_omits_empty_optional_fields(): void
    {
        $product = $this->sampleProduct();

        $array = $product->toArray();

        $this->assertSame('ring-001', $array['id']);
        $this->assertArrayHasKey('price_range', $array);
        $this->assertCount(1, $array['variants']);
        $this->assertArrayNotHasKey('tags', $array);
        $this->assertArrayNotHasKey('metadata', $array);
        $this->assertArrayNotHasKey('rating', $array);
    }

    public function test_availability_serializes_state_and_quantity(): void
    {
        $this->assertSame(
            ['state' => 'in_stock', 'quantity' => 5],
            Availability::inStock(5)->toArray(),
        );

        $this->assertFalse(Availability::outOfStock()->isAvailable());
    }

    private function sampleProduct(): Product
    {
        $price = new Money(149_900, 'TRY');

        return new Product(
            id: 'ring-001',
            title: 'Altın Alyans',
            description: '22 ayar.',
            priceRange: PriceRange::uniform($price),
            variants: [
                new Variant('ring-001-54', '54 mm', $price, Availability::inStock()),
            ],
        );
    }
}
