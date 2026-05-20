<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\Http\Controllers;

use Illuminate\Contracts\Config\Repository as Config;
use Illuminate\Http\JsonResponse;
use Tcgunel\Ucp\Contracts\CheckoutProvider;
use Tcgunel\Ucp\DTO\CheckoutSession;
use Tcgunel\Ucp\Http\Requests\CheckoutCompleteRequest;
use Tcgunel\Ucp\Http\Requests\CheckoutRequest;
use Tcgunel\Ucp\Support\Capability;
use Tcgunel\Ucp\Support\Envelope;

/**
 * Implements the UCP Checkout capability (dev.ucp.shopping.checkout) over the
 * REST binding: create, retrieve, update, complete and cancel checkout
 * sessions.
 *
 * The controller translates between HTTP and the {@see CheckoutProvider}
 * contract; the host application owns session persistence, pricing, tax,
 * fulfilment and payment.
 */
final class CheckoutController extends UcpController
{
    public function __construct(
        private readonly CheckoutProvider $checkout,
        Config $config,
    ) {
        parent::__construct($config);
    }

    public function store(CheckoutRequest $request): JsonResponse
    {
        return $this->session($this->checkout->create($request->toDraft()), 201);
    }

    public function show(string $id): JsonResponse
    {
        $session = $this->checkout->find($id);

        return $session instanceof CheckoutSession ? $this->session($session) : $this->missing($id);
    }

    public function update(string $id, CheckoutRequest $request): JsonResponse
    {
        $session = $this->checkout->update($id, $request->toDraft());

        return $session instanceof CheckoutSession ? $this->session($session) : $this->missing($id);
    }

    public function complete(string $id, CheckoutCompleteRequest $request): JsonResponse
    {
        $session = $this->checkout->complete($id, $request->toPaymentSelection());

        return $session instanceof CheckoutSession ? $this->session($session) : $this->missing($id);
    }

    public function cancel(string $id): JsonResponse
    {
        $session = $this->checkout->cancel($id);

        return $session instanceof CheckoutSession ? $this->session($session) : $this->missing($id);
    }

    private function session(CheckoutSession $session, int $status = 200): JsonResponse
    {
        return $this->respond([
            'ucp' => Envelope::for($this->version(), Capability::CHECKOUT),
            ...$session->toArray(),
        ], $status);
    }

    private function missing(string $id): JsonResponse
    {
        return $this->respond([
            'ucp' => Envelope::for($this->version(), Capability::CHECKOUT),
            'messages' => [[
                'type' => 'error',
                'code' => 'not_found',
                'text' => "No checkout session matches id [{$id}].",
            ]],
        ], 404);
    }
}
