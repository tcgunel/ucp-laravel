<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\Http\Controllers;

use Illuminate\Contracts\Config\Repository as Config;
use Illuminate\Http\JsonResponse;
use Tcgunel\Ucp\Contracts\CartProvider;
use Tcgunel\Ucp\DTO\Cart;
use Tcgunel\Ucp\Http\Requests\CartRequest;
use Tcgunel\Ucp\Support\Capability;
use Tcgunel\Ucp\Support\Envelope;

/**
 * Implements the UCP Cart capability (dev.ucp.shopping.cart) over the REST
 * binding: create, retrieve, update and cancel cart sessions.
 *
 * The controller translates between HTTP and the {@see CartProvider}
 * contract; the host application owns cart persistence and business logic.
 */
final class CartController extends UcpController
{
    public function __construct(
        private readonly CartProvider $carts,
        Config $config,
    ) {
        parent::__construct($config);
    }

    public function store(CartRequest $request): JsonResponse
    {
        return $this->cart($this->carts->create($request->toDraft()), 201);
    }

    public function show(string $id): JsonResponse
    {
        $cart = $this->carts->find($id);

        return $cart instanceof Cart ? $this->cart($cart) : $this->missing($id);
    }

    public function update(string $id, CartRequest $request): JsonResponse
    {
        $cart = $this->carts->update($id, $request->toDraft());

        return $cart instanceof Cart ? $this->cart($cart) : $this->missing($id);
    }

    public function cancel(string $id): JsonResponse
    {
        $cart = $this->carts->cancel($id);

        return $cart instanceof Cart ? $this->cart($cart) : $this->missing($id);
    }

    private function cart(Cart $cart, int $status = 200): JsonResponse
    {
        return $this->respond([
            'ucp' => Envelope::for($this->version(), Capability::CART),
            ...$cart->toArray(),
        ], $status);
    }

    private function missing(string $id): JsonResponse
    {
        return $this->respond([
            'ucp' => Envelope::for($this->version(), Capability::CART),
            'messages' => [[
                'type' => 'error',
                'code' => 'not_found',
                'text' => "No cart matches id [{$id}].",
            ]],
        ], 404);
    }
}
