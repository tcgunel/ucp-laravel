<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\Contracts;

use Tcgunel\Ucp\DTO\CheckoutDraft;
use Tcgunel\Ucp\DTO\CheckoutSession;
use Tcgunel\Ucp\DTO\PaymentSelection;

/**
 * The contract a host application implements to back the UCP Checkout
 * capability (dev.ucp.shopping.checkout), including the Discount and
 * Fulfillment extensions.
 *
 * The host owns persistence and all business logic — pricing, tax, stock,
 * discounts, fulfilment and payment. It maps UCP checkout sessions onto its
 * own order domain. Implementations are resolved from the service container.
 *
 * See docs/checkout-provider.md.
 */
interface CheckoutProvider
{
    /**
     * Create a checkout session.
     *
     * When `CheckoutDraft::$cartId` is set, build the session from that
     * cart's contents and ignore overlapping line items in the draft.
     *
     * Backs `POST /checkout-sessions`.
     */
    public function create(CheckoutDraft $draft): CheckoutSession;

    /**
     * Retrieve a checkout session by id.
     *
     * Backs `GET /checkout-sessions/{id}`. Returns null when none matches.
     */
    public function find(string $id): ?CheckoutSession;

    /**
     * Replace a session's contents — line items, buyer, discount codes and
     * fulfilment selections. UCP checkout updates are a full replacement.
     *
     * Backs `PUT /checkout-sessions/{id}`. Returns null when none matches.
     */
    public function update(string $id, CheckoutDraft $draft): ?CheckoutSession;

    /**
     * Finalize a session with the submitted payment. On success the returned
     * session's status is `completed` and its `order` field is populated.
     * Business failures are reported as messages on the returned session.
     *
     * Backs `POST /checkout-sessions/{id}/complete`. Returns null when none
     * matches.
     */
    public function complete(string $id, PaymentSelection $payment): ?CheckoutSession;

    /**
     * Cancel a checkout session and return its final state.
     *
     * Backs `POST /checkout-sessions/{id}/cancel`. Returns null when none
     * matches.
     */
    public function cancel(string $id): ?CheckoutSession;
}
