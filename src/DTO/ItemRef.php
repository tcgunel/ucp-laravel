<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\DTO;

use Tcgunel\Ucp\Support\Arr;

/**
 * The product reference carried inside a line item — the `item` object of a
 * UCP cart or checkout line. `id` is a catalog product or variant id.
 */
final readonly class ItemRef
{
    public function __construct(
        public string $id,
        public ?string $title = null,
        public ?Money $price = null,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Arr::pruneNull([
            'id' => $this->id,
            'title' => $this->title,
            'price' => $this->price?->toArray(),
        ]);
    }
}
