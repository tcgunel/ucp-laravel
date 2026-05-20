<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\Http\Requests;

use Tcgunel\Ucp\DTO\RequestContext;
use Tcgunel\Ucp\DTO\SelectedOption;

/**
 * Validates `POST /catalog/product` — full product detail, with optional
 * interactive variant narrowing.
 */
final class ProductRequest extends UcpFormRequest
{
    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'id' => ['required', 'string'],
            'selected' => ['nullable', 'array'],
            'selected.*.name' => ['required_with:selected.*', 'string'],
            'selected.*.label' => ['required_with:selected.*', 'string'],
            'preferences' => ['nullable', 'array'],
            'preferences.*' => ['string'],
            'context' => ['nullable', 'array'],
            'context.address_country' => ['nullable', 'string', 'size:2'],
            'context.address_region' => ['nullable', 'string', 'max:64'],
            'context.language' => ['nullable', 'string', 'max:16'],
        ];
    }

    public function productId(): string
    {
        return $this->stringOrNull('id') ?? '';
    }

    /**
     * Option values the shopper has already chosen.
     *
     * @return list<SelectedOption>
     */
    public function selectedOptions(): array
    {
        $selected = $this->input('selected');

        if (! is_array($selected)) {
            return [];
        }

        $result = [];

        foreach ($selected as $item) {
            if (! is_array($item)) {
                continue;
            }

            $name = $item['name'] ?? null;
            $label = $item['label'] ?? null;

            if (is_string($name) && is_string($label)) {
                $result[] = new SelectedOption($name, $label);
            }
        }

        return $result;
    }

    /**
     * Option axes, in the order the agent wants the shopper to resolve them.
     *
     * @return list<string>
     */
    public function preferences(): array
    {
        return $this->stringList('preferences');
    }

    public function context(): RequestContext
    {
        return $this->requestContext();
    }
}
