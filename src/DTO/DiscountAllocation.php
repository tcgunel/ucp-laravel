<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\DTO;

/**
 * How a discount's value is distributed across a session — a JSONPath into
 * the session payload and the amount allocated there.
 */
final readonly class DiscountAllocation
{
    public function __construct(
        public string $path,
        public int $amount,
    ) {}

    /**
     * @return array{path: string, amount: int}
     */
    public function toArray(): array
    {
        return [
            'path' => $this->path,
            'amount' => $this->amount,
        ];
    }
}
