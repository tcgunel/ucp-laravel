<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\DTO;

use Tcgunel\Ucp\Support\Arr;

/**
 * A payment instrument collected for a checkout session — bound to a payment
 * handler advertised in the discovery manifest. The `credential` blob is
 * handler-specific and opaque to this package (e.g. a gateway token).
 */
final readonly class PaymentInstrument
{
    /**
     * @param  array<array-key, mixed>  $credential
     * @param  array<array-key, mixed>  $display
     */
    public function __construct(
        public string $id,
        public string $handlerId,
        public string $type,
        public bool $selected = false,
        public ?Address $billingAddress = null,
        public array $credential = [],
        public array $display = [],
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = Arr::pruneNull([
            'id' => $this->id,
            'handler_id' => $this->handlerId,
            'type' => $this->type,
            'selected' => $this->selected,
            'billing_address' => $this->billingAddress?->toArray(),
        ]);

        if ($this->credential !== []) {
            $data['credential'] = $this->credential;
        }

        if ($this->display !== []) {
            $data['display'] = $this->display;
        }

        return $data;
    }
}
