<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\Tests;

use Tcgunel\Ucp\Contracts\CheckoutProvider;
use Tcgunel\Ucp\DTO\Ap2;
use Tcgunel\Ucp\DTO\CheckoutDraft;
use Tcgunel\Ucp\DTO\CheckoutSession;
use Tcgunel\Ucp\DTO\ItemRef;
use Tcgunel\Ucp\DTO\LineItem;
use Tcgunel\Ucp\DTO\Money;
use Tcgunel\Ucp\DTO\Order;
use Tcgunel\Ucp\DTO\PaymentSelection;
use Tcgunel\Ucp\DTO\SessionLink;
use Tcgunel\Ucp\DTO\Total;
use Tcgunel\Ucp\Enums\CheckoutStatus;

/**
 * An in-memory checkout provider with a single fixture session (`chk_001`),
 * used to exercise the checkout endpoints without a database.
 */
final class FakeCheckoutProvider implements CheckoutProvider
{
    public function create(CheckoutDraft $draft): CheckoutSession
    {
        return $this->session('chk_001', CheckoutStatus::ReadyForComplete, $draft);
    }

    public function find(string $id): ?CheckoutSession
    {
        return $id === 'chk_001' ? $this->session('chk_001', CheckoutStatus::ReadyForComplete) : null;
    }

    public function update(string $id, CheckoutDraft $draft): ?CheckoutSession
    {
        return $id === 'chk_001' ? $this->session('chk_001', CheckoutStatus::ReadyForComplete, $draft) : null;
    }

    public function complete(string $id, PaymentSelection $payment): ?CheckoutSession
    {
        if ($id !== 'chk_001') {
            return null;
        }

        return $this->session(
            'chk_001',
            CheckoutStatus::Completed,
            order: new Order(
                id: 'order_001',
                checkoutId: 'chk_001',
                permalinkUrl: 'https://example.com/orders/order_001',
                currency: 'TRY',
            ),
            ap2: $payment->checkoutMandate !== null
                ? new Ap2(merchantAuthorization: 'merchant.authorization.fake', checkoutMandate: $payment->checkoutMandate)
                : null,
        );
    }

    public function cancel(string $id): ?CheckoutSession
    {
        return $id === 'chk_001' ? $this->session('chk_001', CheckoutStatus::Canceled) : null;
    }

    private function session(
        string $id,
        CheckoutStatus $status,
        ?CheckoutDraft $draft = null,
        ?Order $order = null,
        ?Ap2 $ap2 = null,
    ): CheckoutSession {
        $price = new Money(149_900, 'TRY');
        $quantity = $draft !== null && $draft->lineItems !== [] ? $draft->lineItems[0]->quantity : 1;
        $lineTotal = $price->amount * $quantity;

        return new CheckoutSession(
            id: $id,
            status: $status,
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
            links: [new SessionLink(SessionLink::TERMS_OF_SERVICE, 'https://example.com/terms')],
            order: $order,
            ap2: $ap2,
        );
    }
}
