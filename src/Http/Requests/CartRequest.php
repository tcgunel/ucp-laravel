<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\Http\Requests;

use Tcgunel\Ucp\DTO\CartDraft;

/**
 * Validates `POST /carts` and `PUT /carts/{id}`, mapping the body onto a
 * {@see CartDraft}. Structural problems fail validation; business rules
 * (unknown items, stock) are the CartProvider's responsibility.
 */
final class CartRequest extends SessionFormRequest
{
    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'line_items' => ['nullable', 'array'],
            'line_items.*.item' => ['required', 'array'],
            'line_items.*.item.id' => ['required', 'string'],
            'line_items.*.id' => ['nullable', 'string'],
            'line_items.*.quantity' => ['required', 'integer', 'min:0'],
            'buyer' => ['nullable', 'array'],
            'buyer.first_name' => ['nullable', 'string'],
            'buyer.last_name' => ['nullable', 'string'],
            'buyer.email' => ['nullable', 'email'],
            'buyer.phone' => ['nullable', 'string'],
            'discounts' => ['nullable', 'array'],
            'discounts.codes' => ['nullable', 'array'],
            'discounts.codes.*' => ['string'],
            'context' => ['nullable', 'array'],
            'context.address_country' => ['nullable', 'string', 'size:2'],
            'context.address_region' => ['nullable', 'string', 'max:64'],
            'context.language' => ['nullable', 'string', 'max:16'],
        ];
    }

    public function toDraft(): CartDraft
    {
        return new CartDraft(
            lineItems: $this->lineItemInputs(),
            buyer: $this->buyer(),
            discountCodes: $this->discountCodes(),
            context: $this->requestContext(),
        );
    }
}
