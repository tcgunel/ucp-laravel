<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\Http\Requests;

use Tcgunel\Ucp\DTO\CheckoutDraft;
use Tcgunel\Ucp\DTO\FulfillmentSelection;

/**
 * Validates `POST /checkout-sessions` and `PUT /checkout-sessions/{id}`,
 * mapping the body onto a {@see CheckoutDraft}.
 */
final class CheckoutRequest extends SessionFormRequest
{
    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'cart_id' => ['nullable', 'string'],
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
            'fulfillment' => ['nullable', 'array'],
            'fulfillment.methods' => ['nullable', 'array'],
            'context' => ['nullable', 'array'],
            'context.address_country' => ['nullable', 'string', 'size:2'],
            'context.address_region' => ['nullable', 'string', 'max:64'],
            'context.language' => ['nullable', 'string', 'max:16'],
        ];
    }

    public function toDraft(): CheckoutDraft
    {
        return new CheckoutDraft(
            lineItems: $this->lineItemInputs(),
            buyer: $this->buyer(),
            discountCodes: $this->discountCodes(),
            cartId: $this->stringOrNull('cart_id'),
            fulfillmentSelections: $this->fulfillmentSelections(),
            context: $this->requestContext(),
        );
    }

    /**
     * Parse the shipping options an agent has selected, from the nested
     * `fulfillment.methods[].groups[].selected_option_id` structure.
     *
     * @return list<FulfillmentSelection>
     */
    private function fulfillmentSelections(): array
    {
        $fulfillment = $this->input('fulfillment');

        if (! is_array($fulfillment)) {
            return [];
        }

        $methods = $fulfillment['methods'] ?? null;

        if (! is_array($methods)) {
            return [];
        }

        $result = [];

        foreach ($methods as $method) {
            if (! is_array($method)) {
                continue;
            }

            $groups = $method['groups'] ?? null;

            if (! is_array($groups)) {
                continue;
            }

            foreach ($groups as $group) {
                $selection = $this->fulfillmentSelection($group);

                if ($selection !== null) {
                    $result[] = $selection;
                }
            }
        }

        return $result;
    }

    private function fulfillmentSelection(mixed $group): ?FulfillmentSelection
    {
        if (! is_array($group)) {
            return null;
        }

        $groupId = $group['id'] ?? null;
        $optionId = $group['selected_option_id'] ?? null;

        if (is_string($groupId) && $groupId !== '' && is_string($optionId) && $optionId !== '') {
            return new FulfillmentSelection($groupId, $optionId);
        }

        return null;
    }
}
