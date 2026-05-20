<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\DTO;

use Tcgunel\Ucp\Support\Arr;

/**
 * One line of a cost breakdown. Amounts are integers in the currency's
 * minor units; discount totals are negative.
 */
final readonly class Total
{
    public const SUBTOTAL = 'subtotal';

    public const TAX = 'tax';

    public const FULFILLMENT = 'fulfillment';

    public const DISCOUNT = 'discount';

    public const TOTAL = 'total';

    public function __construct(
        public string $type,
        public int $amount,
        public ?string $displayText = null,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Arr::pruneNull([
            'type' => $this->type,
            'amount' => $this->amount,
            'display_text' => $this->displayText,
        ]);
    }
}
