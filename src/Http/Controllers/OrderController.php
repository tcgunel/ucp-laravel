<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\Http\Controllers;

use Illuminate\Contracts\Config\Repository as Config;
use Illuminate\Http\JsonResponse;
use Tcgunel\Ucp\Contracts\OrderProvider;
use Tcgunel\Ucp\DTO\Order;
use Tcgunel\Ucp\Order\OrderWebhookDispatcher;
use Tcgunel\Ucp\Support\Capability;
use Tcgunel\Ucp\Support\Envelope;

/**
 * Implements the pull side of the UCP Order capability
 * (dev.ucp.shopping.order): `GET /orders/{id}`.
 *
 * Order-lifecycle updates are pushed to agents separately by
 * {@see OrderWebhookDispatcher}.
 */
final class OrderController extends UcpController
{
    public function __construct(
        private readonly OrderProvider $orders,
        Config $config,
    ) {
        parent::__construct($config);
    }

    public function show(string $id): JsonResponse
    {
        $order = $this->orders->find($id);

        if (! $order instanceof Order) {
            return $this->respond([
                'ucp' => Envelope::for($this->version(), Capability::ORDER),
                'messages' => [[
                    'type' => 'error',
                    'code' => 'not_found',
                    'text' => "No order matches id [{$id}].",
                ]],
            ], 404);
        }

        return $this->respond([
            'ucp' => Envelope::for($this->version(), Capability::ORDER),
            ...$order->toArray(),
        ]);
    }
}
