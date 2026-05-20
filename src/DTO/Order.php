<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\DTO;

use Tcgunel\Ucp\Support\Arr;

/**
 * A reference to the order produced when a checkout session is completed.
 * Present on the session's `order` field once `status` is `completed`.
 */
final readonly class Order
{
    public function __construct(
        public string $id,
        public ?string $status = null,
        public ?string $url = null,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Arr::pruneNull([
            'id' => $this->id,
            'status' => $this->status,
            'url' => $this->url,
        ]);
    }
}
