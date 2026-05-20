<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\DTO;

/**
 * A normalized checkout create/update request handed to a CheckoutProvider.
 *
 * On create, an agent may supply `cartId` to convert an existing cart — the
 * provider then uses the cart's contents and ignores any overlapping line
 * items in the payload. UCP checkout updates are a full replacement.
 */
final readonly class CheckoutDraft
{
    /**
     * @param  list<LineItemInput>  $lineItems
     * @param  list<string>  $discountCodes
     * @param  list<FulfillmentSelection>  $fulfillmentSelections
     */
    public function __construct(
        public array $lineItems = [],
        public ?Buyer $buyer = null,
        public array $discountCodes = [],
        public ?string $cartId = null,
        public array $fulfillmentSelections = [],
        public RequestContext $context = new RequestContext,
    ) {}
}
