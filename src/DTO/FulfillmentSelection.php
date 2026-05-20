<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\DTO;

/**
 * A fulfilment choice parsed from a checkout update body: the shipping
 * option an agent selected for a given fulfilment group.
 */
final readonly class FulfillmentSelection
{
    public function __construct(
        public string $groupId,
        public string $optionId,
    ) {}
}
