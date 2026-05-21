<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\Order;

use Illuminate\Contracts\Config\Repository as Config;
use Illuminate\Support\Facades\Http;
use Tcgunel\Ucp\Contracts\MessageSigner;
use Tcgunel\Ucp\DTO\Order;
use Tcgunel\Ucp\Support\Capability;
use Tcgunel\Ucp\Support\Envelope;

/**
 * Pushes order-lifecycle events to the platform's webhook URL — the outbound
 * half of the UCP Order capability.
 *
 * Call {@see dispatch()} from your domain events (order shipped, delivered,
 * refunded). The body is signed by the configured {@see MessageSigner} using
 * RFC 9421 HTTP Message Signatures; with the null signer it is sent unsigned.
 */
final class OrderWebhookDispatcher
{
    public function __construct(
        private readonly Config $config,
        private readonly MessageSigner $signer,
    ) {}

    /**
     * Push an order event to the configured platform webhook URL.
     *
     * Returns false when no webhook URL is configured, the payload cannot be
     * encoded, or the platform does not return a success status.
     */
    public function dispatch(Order $order, string $event = 'order.updated'): bool
    {
        $url = $this->config->get('ucp.order.webhook_url');

        if (! is_string($url) || $url === '') {
            return false;
        }

        $body = json_encode([
            'ucp' => Envelope::for($this->version(), Capability::ORDER),
            'type' => $event,
            'order' => $order->toArray(),
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        if ($body === false) {
            return false;
        }

        $headers = [
            'Content-Type' => 'application/json',
            'Content-Digest' => 'sha-256=:'.base64_encode(hash('sha256', $body, true)).':',
        ];

        $headers = array_merge($headers, $this->signer->signRequest('POST', $url, $body, $headers));

        return Http::withHeaders($headers)
            ->withBody($body, 'application/json')
            ->post($url)
            ->successful();
    }

    private function version(): string
    {
        $version = $this->config->get('ucp.version', '2026-04-08');

        return is_string($version) ? $version : '2026-04-08';
    }
}
