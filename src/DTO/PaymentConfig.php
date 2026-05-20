<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\DTO;

/**
 * The `payment` block of a checkout session — the instruments collected for
 * it. Available payment handlers are advertised separately in the discovery
 * manifest (`payment_handlers`).
 */
final readonly class PaymentConfig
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

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'instruments' => array_map(
                static fn (PaymentInstrument $instrument): array => $instrument->toArray(),
                $this->instruments,
            ),
        ];
    }
}
