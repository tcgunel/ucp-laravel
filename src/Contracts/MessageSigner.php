<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\Contracts;

/**
 * The contract a host application implements for the ES256 cryptography UCP
 * needs: signing outbound order webhooks and the AP2 mandate exchange.
 *
 * Keeping this behind a contract lets the host choose its own crypto library
 * and key management; the package stays dependency-light. The keys' public
 * halves are published in the discovery manifest's `signing_keys`.
 */
interface MessageSigner
{
    /**
     * Produce the HTTP Message Signature headers (RFC 9421) covering an
     * outbound request — used to sign order-lifecycle webhooks.
     *
     * @param  array<string, string>  $headers  Headers the signature covers.
     * @return array<string, string> Headers to add to the request, e.g.
     *                               `Signature` and `Signature-Input`.
     */
    public function signRequest(string $method, string $url, string $body, array $headers): array;

    /**
     * Produce a JWS detached-content signature (RFC 7515 Appendix F) over the
     * payload — used for the AP2 `merchant_authorization`.
     */
    public function signDetached(string $payload): string;

    /**
     * Verify a JWS detached-content signature against its payload — used for
     * the AP2 `checkout_mandate`.
     */
    public function verifyDetached(string $payload, string $signature): bool;
}
