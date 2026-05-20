<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\Cart;

use Tcgunel\Ucp\Contracts\CartProvider;
use Tcgunel\Ucp\DTO\Cart;
use Tcgunel\Ucp\DTO\CartDraft;
use Tcgunel\Ucp\DTO\SessionMessage;

/**
 * A cart provider that holds nothing.
 *
 * Bound by default so the package installs cleanly: while it is in place the
 * Cart capability is not advertised in the discovery manifest. Replace it via
 * the `ucp.cart_provider` config key.
 */
final class NullCartProvider implements CartProvider
{
    public function create(CartDraft $draft): Cart
    {
        return new Cart(
            id: 'ucp_unconfigured',
            currency: 'XXX',
            messages: [SessionMessage::error('No cart provider is configured.', 'capability_unavailable')],
        );
    }

    public function find(string $id): ?Cart
    {
        return null;
    }

    public function update(string $id, CartDraft $draft): ?Cart
    {
        return null;
    }

    public function cancel(string $id): ?Cart
    {
        return null;
    }
}
