<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\DTO;

/**
 * A single resolved option selection on a variant or in a product-detail
 * request — e.g. {name: "Color", label: "Blue"}.
 */
final readonly class SelectedOption
{
    public function __construct(
        public string $name,
        public string $label,
    ) {}

    /**
     * @return array{name: string, label: string}
     */
    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'label' => $this->label,
        ];
    }
}
