<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\DTO;

use Tcgunel\Ucp\Support\Arr;

/**
 * The person a cart or checkout session is for. Every field is optional —
 * an agent may build a session before the buyer is known.
 */
final readonly class Buyer
{
    public function __construct(
        public ?string $firstName = null,
        public ?string $lastName = null,
        public ?string $email = null,
        public ?string $phone = null,
    ) {}

    public function isEmpty(): bool
    {
        return $this->firstName === null
            && $this->lastName === null
            && $this->email === null
            && $this->phone === null;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Arr::pruneNull([
            'first_name' => $this->firstName,
            'last_name' => $this->lastName,
            'email' => $this->email,
            'phone' => $this->phone,
        ]);
    }
}
