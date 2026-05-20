<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\DTO;

use Tcgunel\Ucp\Support\Arr;

/**
 * A set of line items fulfilled together, the options available for them,
 * and the option the shopper has selected (if any). An agent chooses a
 * shipping method by setting `selectedOptionId` on a checkout update.
 */
final readonly class FulfillmentGroup
{
    /**
     * @param  list<string>  $lineItemIds
     * @param  list<FulfillmentOption>  $options
     */
    public function __construct(
        public string $id,
        public array $lineItemIds = [],
        public array $options = [],
        public ?string $selectedOptionId = null,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Arr::pruneNull([
            'id' => $this->id,
            'line_item_ids' => $this->lineItemIds,
            'options' => array_map(
                static fn (FulfillmentOption $option): array => $option->toArray(),
                $this->options,
            ),
            'selected_option_id' => $this->selectedOptionId,
        ]);
    }
}
