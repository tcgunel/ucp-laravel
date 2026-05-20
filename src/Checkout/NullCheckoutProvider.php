<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\Checkout;

use Tcgunel\Ucp\Contracts\CheckoutProvider;
use Tcgunel\Ucp\DTO\CheckoutDraft;
use Tcgunel\Ucp\DTO\CheckoutSession;
use Tcgunel\Ucp\DTO\PaymentSelection;
use Tcgunel\Ucp\DTO\SessionMessage;
use Tcgunel\Ucp\Enums\CheckoutStatus;

/**
 * A checkout provider that holds nothing.
 *
 * Bound by default so the package installs cleanly: while it is in place the
 * Checkout capability is not advertised in the discovery manifest. Replace it
 * via the `ucp.checkout_provider` config key.
 */
final class NullCheckoutProvider implements CheckoutProvider
{
    public function create(CheckoutDraft $draft): CheckoutSession
    {
        return new CheckoutSession(
            id: 'ucp_unconfigured',
            status: CheckoutStatus::Incomplete,
            currency: 'XXX',
            messages: [SessionMessage::error('No checkout provider is configured.', 'capability_unavailable')],
        );
    }

    public function find(string $id): ?CheckoutSession
    {
        return null;
    }

    public function update(string $id, CheckoutDraft $draft): ?CheckoutSession
    {
        return null;
    }

    public function complete(string $id, PaymentSelection $payment): ?CheckoutSession
    {
        return null;
    }

    public function cancel(string $id): ?CheckoutSession
    {
        return null;
    }
}
