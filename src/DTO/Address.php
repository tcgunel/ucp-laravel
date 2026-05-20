<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\DTO;

use Tcgunel\Ucp\Support\Arr;

/**
 * A postal address — used for billing on a payment instrument and for
 * shipping destinations.
 */
final readonly class Address
{
    public function __construct(
        public ?string $name = null,
        public ?string $line1 = null,
        public ?string $line2 = null,
        public ?string $city = null,
        public ?string $region = null,
        public ?string $postalCode = null,
        public ?string $country = null,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Arr::pruneNull([
            'name' => $this->name,
            'line1' => $this->line1,
            'line2' => $this->line2,
            'city' => $this->city,
            'region' => $this->region,
            'postal_code' => $this->postalCode,
            'country' => $this->country,
        ]);
    }
}
