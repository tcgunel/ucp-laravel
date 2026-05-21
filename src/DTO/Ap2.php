<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\DTO;

use Tcgunel\Ucp\Contracts\MessageSigner;
use Tcgunel\Ucp\Support\Arr;

/**
 * The `ap2` block of a checkout session, contributed by the AP2 Mandates
 * extension (dev.ucp.shopping.ap2_mandate).
 *
 * Both values are JWS detached-content signatures (RFC 7515 Appendix F):
 *
 * - `merchantAuthorization` — the business's signature over the checkout
 *   terms, embedded in checkout responses.
 * - `checkoutMandate` — the agent's cryptographic proof that the user
 *   authorized this exact checkout, supplied on `complete`.
 *
 * Signing and verification are delegated to a {@see MessageSigner}.
 */
final readonly class Ap2
{
    public function __construct(
        public ?string $merchantAuthorization = null,
        public ?string $checkoutMandate = null,
    ) {}

    public function isEmpty(): bool
    {
        return $this->merchantAuthorization === null && $this->checkoutMandate === null;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Arr::pruneNull([
            'merchant_authorization' => $this->merchantAuthorization,
            'checkout_mandate' => $this->checkoutMandate,
        ]);
    }
}
