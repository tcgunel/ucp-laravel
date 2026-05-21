<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\Http\Requests;

use Tcgunel\Ucp\DTO\Address;
use Tcgunel\Ucp\DTO\PaymentInstrument;
use Tcgunel\Ucp\DTO\PaymentSelection;

/**
 * Validates `POST /checkout-sessions/{id}/complete`, mapping the submitted
 * payment instruments — and, under the AP2 extension, the signed
 * `checkout_mandate` — onto a {@see PaymentSelection}.
 */
final class CheckoutCompleteRequest extends UcpFormRequest
{
    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'payment' => ['nullable', 'array'],
            'payment.instruments' => ['nullable', 'array'],
            'payment.instruments.*.id' => ['required', 'string'],
            'payment.instruments.*.handler_id' => ['required', 'string'],
            'payment.instruments.*.type' => ['required', 'string'],
            'payment.instruments.*.selected' => ['nullable', 'boolean'],
            'payment.instruments.*.billing_address' => ['nullable', 'array'],
            'payment.instruments.*.credential' => ['nullable', 'array'],
            'payment.instruments.*.display' => ['nullable', 'array'],
            'ap2' => ['nullable', 'array'],
            'ap2.checkout_mandate' => ['nullable', 'string'],
        ];
    }

    public function toPaymentSelection(): PaymentSelection
    {
        return new PaymentSelection(
            instruments: $this->instruments(),
            checkoutMandate: $this->stringOrNull('ap2.checkout_mandate'),
        );
    }

    /**
     * @return list<PaymentInstrument>
     */
    private function instruments(): array
    {
        $payment = $this->input('payment');
        $instruments = is_array($payment) ? ($payment['instruments'] ?? null) : null;

        if (! is_array($instruments)) {
            return [];
        }

        $result = [];

        foreach ($instruments as $instrument) {
            $parsed = $this->instrument($instrument);

            if ($parsed !== null) {
                $result[] = $parsed;
            }
        }

        return $result;
    }

    private function instrument(mixed $instrument): ?PaymentInstrument
    {
        if (! is_array($instrument)) {
            return null;
        }

        $id = $instrument['id'] ?? null;
        $handlerId = $instrument['handler_id'] ?? null;
        $type = $instrument['type'] ?? null;

        if (! is_string($id) || ! is_string($handlerId) || ! is_string($type)) {
            return null;
        }

        $credential = $instrument['credential'] ?? null;
        $display = $instrument['display'] ?? null;

        return new PaymentInstrument(
            id: $id,
            handlerId: $handlerId,
            type: $type,
            selected: (bool) ($instrument['selected'] ?? false),
            billingAddress: $this->address($instrument['billing_address'] ?? null),
            credential: is_array($credential) ? $credential : [],
            display: is_array($display) ? $display : [],
        );
    }

    private function address(mixed $value): ?Address
    {
        if (! is_array($value)) {
            return null;
        }

        return new Address(
            name: $this->stringFrom($value, 'name'),
            line1: $this->stringFrom($value, 'line1'),
            line2: $this->stringFrom($value, 'line2'),
            city: $this->stringFrom($value, 'city'),
            region: $this->stringFrom($value, 'region'),
            postalCode: $this->stringFrom($value, 'postal_code'),
            country: $this->stringFrom($value, 'country'),
        );
    }

    /**
     * @param  array<array-key, mixed>  $data
     */
    private function stringFrom(array $data, string $key): ?string
    {
        $value = $data[$key] ?? null;

        return is_string($value) && $value !== '' ? $value : null;
    }
}
