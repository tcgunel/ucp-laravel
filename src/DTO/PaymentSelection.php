<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\DTO;

/**
 * The payment submitted with a checkout `complete` request: the chosen
 * instruments and, when the AP2 Mandates extension is active, the agent's
 * signed `checkout_mandate`.
 */
final readonly class PaymentSelection
{
    /**
     * @param  list<PaymentInstrument>  $instruments
     */
    public function __construct(
        public array $instruments = [],
        public ?string $checkoutMandate = null,
    ) {}

    public function isEmpty(): bool
    {
        return $this->instruments === [] && $this->checkoutMandate === null;
    }
}
