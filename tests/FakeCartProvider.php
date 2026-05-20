<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\Tests;

use Tcgunel\Ucp\Contracts\CartProvider;
use Tcgunel\Ucp\DTO\Cart;
use Tcgunel\Ucp\DTO\CartDraft;
use Tcgunel\Ucp\DTO\ItemRef;
use Tcgunel\Ucp\DTO\LineItem;
use Tcgunel\Ucp\DTO\Money;
use Tcgunel\Ucp\DTO\Total;

/**
 * An in-memory cart provider with a single fixture cart (`cart_001`), used to
 * exercise the cart endpoints without a database.
 */
final class FakeCartProvider implements CartProvider
{
    public function create(CartDraft $draft): Cart
    {
        return $this->cart('cart_001', $draft);
    }

    public function find(string $id): ?Cart
    {
        return $id === 'cart_001' ? $this->cart('cart_001') : null;
    }

    public function update(string $id, CartDraft $draft): ?Cart
    {
        return $id === 'cart_001' ? $this->cart('cart_001', $draft) : null;
    }

    public function cancel(string $id): ?Cart
    {
        return $id === 'cart_001' ? $this->cart('cart_001') : null;
    }

    private function cart(string $id, ?CartDraft $draft = null): Cart
    {
        $price = new Money(149_900, 'TRY');
        $quantity = $draft !== null && $draft->lineItems !== [] ? $draft->lineItems[0]->quantity : 1;
        $lineTotal = $price->amount * $quantity;

        return new Cart(
            id: $id,
            currency: 'TRY',
            lineItems: [
                new LineItem(
                    id: 'li_1',
                    item: new ItemRef('ring-001', 'Altın Alyans 22 Ayar', $price),
                    quantity: $quantity,
                    totals: [new Total(Total::TOTAL, $lineTotal)],
                ),
            ],
            totals: [
                new Total(Total::SUBTOTAL, $lineTotal, 'Ara Toplam'),
                new Total(Total::TOTAL, $lineTotal, 'Toplam'),
            ],
        );
    }
}
