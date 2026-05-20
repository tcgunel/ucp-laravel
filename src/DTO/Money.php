<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\DTO;

/**
 * A monetary amount in UCP form: an integer in the currency's minor units
 * (e.g. kuruş for TRY, cents for USD) plus an ISO 4217 currency code.
 *
 * Note: UCP minor units are typically 2 decimal places. If your application
 * stores money at a different precision, convert in your CatalogProvider —
 * see docs/catalog-provider.md.
 */
final readonly class Money
{
    public string $currency;

    public function __construct(
        public int $amount,
        string $currency,
    ) {
        $this->currency = strtoupper($currency);
    }

    public static function of(int $amount, string $currency): self
    {
        return new self($amount, $currency);
    }

    /**
     * @return array{amount: int, currency: string}
     */
    public function toArray(): array
    {
        return [
            'amount' => $this->amount,
            'currency' => $this->currency,
        ];
    }
}
