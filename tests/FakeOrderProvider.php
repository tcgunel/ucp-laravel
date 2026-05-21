<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\Tests;

use Tcgunel\Ucp\Contracts\OrderProvider;
use Tcgunel\Ucp\DTO\ItemRef;
use Tcgunel\Ucp\DTO\Money;
use Tcgunel\Ucp\DTO\Order;
use Tcgunel\Ucp\DTO\OrderLineItem;
use Tcgunel\Ucp\DTO\Total;
use Tcgunel\Ucp\Enums\OrderLineItemStatus;

/**
 * An in-memory order provider with a single fixture order (`order_001`),
 * used to exercise the order endpoint and webhook dispatcher.
 */
final class FakeOrderProvider implements OrderProvider
{
    public function find(string $id): ?Order
    {
        if ($id !== 'order_001') {
            return null;
        }

        $price = new Money(149_900, 'TRY');

        return new Order(
            id: 'order_001',
            checkoutId: 'chk_001',
            permalinkUrl: 'https://example.com/orders/order_001',
            currency: 'TRY',
            lineItems: [
                new OrderLineItem(
                    id: 'li_1',
                    item: new ItemRef('ring-001', 'Altın Alyans 22 Ayar', $price),
                    quantity: 1,
                    status: OrderLineItemStatus::Fulfilled,
                    totals: [new Total(Total::TOTAL, $price->amount)],
                ),
            ],
            totals: [new Total(Total::TOTAL, $price->amount, 'Toplam')],
        );
    }
}
