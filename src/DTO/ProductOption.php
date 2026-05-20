<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\DTO;

/**
 * A product-level option axis (e.g. "Color") and the values it can take.
 * Per-variant selections are expressed with {@see SelectedOption}.
 */
final readonly class ProductOption
{
    /**
     * @param  list<string>  $values
     */
    public function __construct(
        public string $name,
        public array $values = [],
    ) {}

    /**
     * @return array{name: string, values: list<string>}
     */
    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'values' => $this->values,
        ];
    }
}
