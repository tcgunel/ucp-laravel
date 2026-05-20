<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\Contracts;

use Tcgunel\Ucp\DTO\Cart;
use Tcgunel\Ucp\DTO\CartDraft;

/**
 * The contract a host application implements to back the UCP Cart capability
 * (dev.ucp.shopping.cart).
 *
 * The host owns persistence: it decides where carts live and how they map
 * onto its own domain. Implementations are resolved from the service
 * container, so they may type-hint their own dependencies.
 *
 * See docs/checkout-provider.md.
 */
interface CartProvider
{
    /**
     * Create a new cart session from the requested contents.
     *
     * Backs `POST /carts`.
     */
    public function create(CartDraft $draft): Cart;

    /**
     * Retrieve a cart by id.
     *
     * Backs `GET /carts/{id}`. Returns null when no cart matches.
     */
    public function find(string $id): ?Cart;

    /**
     * Replace a cart's contents — UCP cart updates are a full replacement.
     *
     * Backs `PUT /carts/{id}`. Returns null when no cart matches.
     */
    public function update(string $id, CartDraft $draft): ?Cart;

    /**
     * Cancel a cart and return its final state.
     *
     * Backs `POST /carts/{id}/cancel`. Returns null when no cart matches.
     */
    public function cancel(string $id): ?Cart;
}
