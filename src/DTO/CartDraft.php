<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\DTO;

/**
 * A normalized cart create/update request handed to a CartProvider — the
 * desired line items, buyer and discount codes. UCP cart updates are a full
 * replacement of the session.
 */
final readonly class CartDraft
{
    /**
     * @param  list<LineItemInput>  $lineItems
     * @param  list<string>  $discountCodes
     */
    public function __construct(
        public array $lineItems = [],
        public ?Buyer $buyer = null,
        public array $discountCodes = [],
        public RequestContext $context = new RequestContext,
    ) {}
}
