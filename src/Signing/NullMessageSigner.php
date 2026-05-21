<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\Signing;

use Tcgunel\Ucp\Contracts\MessageSigner;

/**
 * A message signer that signs nothing.
 *
 * Bound by default so the package installs cleanly. While it is in place:
 * outbound order webhooks are sent unsigned, and the AP2 Mandates capability
 * is not advertised. Provide a real implementation — backed by your crypto
 * library and EC P-256 keys — via the `ucp.message_signer` config key.
 */
final class NullMessageSigner implements MessageSigner
{
    /**
     * @param  array<string, string>  $headers
     * @return array<string, string>
     */
    public function signRequest(string $method, string $url, string $body, array $headers): array
    {
        return [];
    }

    public function signDetached(string $payload): string
    {
        return '';
    }

    public function verifyDetached(string $payload, string $signature): bool
    {
        return false;
    }
}
