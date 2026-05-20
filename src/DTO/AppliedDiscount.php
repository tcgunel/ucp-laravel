<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\DTO;

use Tcgunel\Ucp\Support\Arr;

/**
 * A discount that has been applied to a session — code-based or automatic.
 * `amount` is a positive integer (minor units); its effect on totals is
 * recorded as a negative `discount` line.
 */
final readonly class AppliedDiscount
{
    /** Discount applied to each matching line independently. */
    public const METHOD_EACH = 'each';

    /** Discount spread across the matching lines as a whole. */
    public const METHOD_ACROSS = 'across';

    /**
     * @param  list<DiscountAllocation>  $allocations
     */
    public function __construct(
        public string $title,
        public int $amount,
        public ?string $code = null,
        public ?bool $automatic = null,
        public ?string $method = null,
        public ?int $priority = null,
        public array $allocations = [],
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = Arr::pruneNull([
            'code' => $this->code,
            'title' => $this->title,
            'amount' => $this->amount,
            'automatic' => $this->automatic,
            'method' => $this->method,
            'priority' => $this->priority,
        ]);

        if ($this->allocations !== []) {
            $data['allocations'] = array_map(
                static fn (DiscountAllocation $allocation): array => $allocation->toArray(),
                $this->allocations,
            );
        }

        return $data;
    }
}
