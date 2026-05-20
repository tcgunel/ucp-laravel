<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\DTO;

/**
 * The payment instruments submitted with a checkout `complete` request.
 */
final readonly class PaymentSelection
{
    /**
     * @param  list<PaymentInstrument>  $instruments
     */
    public function __construct(
        public array $instruments = [],
    ) {}

    public function isEmpty(): bool
    {
        return $this->instruments === [];
    }
}
