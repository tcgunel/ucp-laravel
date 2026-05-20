<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\Http\Requests;

use Tcgunel\Ucp\DTO\Buyer;
use Tcgunel\Ucp\DTO\LineItemInput;

/**
 * Shared base for cart and checkout request objects: parsers for the line
 * item, buyer and discount-code structures common to both capabilities.
 */
abstract class SessionFormRequest extends UcpFormRequest
{
    /**
     * @return list<LineItemInput>
     */
    protected function lineItemInputs(): array
    {
        $lineItems = $this->input('line_items');

        if (! is_array($lineItems)) {
            return [];
        }

        $result = [];

        foreach ($lineItems as $lineItem) {
            if (! is_array($lineItem)) {
                continue;
            }

            $itemId = $this->itemId($lineItem);
            $quantity = $this->quantity($lineItem);

            if ($itemId === null || $quantity === null) {
                continue;
            }

            $lineItemId = isset($lineItem['id']) && is_string($lineItem['id']) ? $lineItem['id'] : null;

            $result[] = new LineItemInput($itemId, $quantity, $lineItemId);
        }

        return $result;
    }

    protected function buyer(): ?Buyer
    {
        $buyer = new Buyer(
            firstName: $this->stringOrNull('buyer.first_name'),
            lastName: $this->stringOrNull('buyer.last_name'),
            email: $this->stringOrNull('buyer.email'),
            phone: $this->stringOrNull('buyer.phone'),
        );

        return $buyer->isEmpty() ? null : $buyer;
    }

    /**
     * @return list<string>
     */
    protected function discountCodes(): array
    {
        return $this->stringList('discounts.codes');
    }

    /**
     * @param  array<array-key, mixed>  $lineItem
     */
    private function itemId(array $lineItem): ?string
    {
        $item = $lineItem['item'] ?? null;

        if (is_array($item) && isset($item['id']) && is_string($item['id']) && $item['id'] !== '') {
            return $item['id'];
        }

        return null;
    }

    /**
     * @param  array<array-key, mixed>  $lineItem
     */
    private function quantity(array $lineItem): ?int
    {
        $quantity = $lineItem['quantity'] ?? null;

        if (is_int($quantity)) {
            return $quantity;
        }

        return is_numeric($quantity) ? (int) $quantity : null;
    }
}
