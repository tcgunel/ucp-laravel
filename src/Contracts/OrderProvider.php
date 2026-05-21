<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\Contracts;

use Tcgunel\Ucp\DTO\Order;
use Tcgunel\Ucp\Order\OrderWebhookDispatcher;

/**
 * The contract a host application implements to back the UCP Order capability
 * (dev.ucp.shopping.order) — the pull side, `GET /orders/{id}`.
 *
 * Order-lifecycle updates are pushed to agents separately; see
 * {@see OrderWebhookDispatcher}.
 */
interface OrderProvider
{
    /**
     * Retrieve an order by id.
     *
     * Backs `GET /orders/{id}`. Returns null when no order matches.
     */
    public function find(string $id): ?Order;
}
