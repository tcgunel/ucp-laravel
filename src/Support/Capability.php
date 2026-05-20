<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\Support;

/**
 * Canonical UCP capability and operation identifiers, in the reverse-domain
 * notation defined by the specification.
 *
 * @see https://ucp.dev/specification/overview
 */
final class Capability
{
    /** Product discovery — search and lookup. */
    public const CATALOG = 'dev.ucp.shopping.catalog';

    /** Basket building before purchase intent. */
    public const CART = 'dev.ucp.shopping.cart';

    /** Checkout session creation and management. */
    public const CHECKOUT = 'dev.ucp.shopping.checkout';

    /** Asynchronous order lifecycle updates. */
    public const ORDER = 'dev.ucp.shopping.order';

    /** Fulfillment options — extends checkout. */
    public const FULFILLMENT = 'dev.ucp.shopping.fulfillment';

    /** Discount application — extends checkout/cart. */
    public const DISCOUNT = 'dev.ucp.shopping.discount';

    /** Cryptographic payment authorization for autonomous agents. */
    public const AP2_MANDATE = 'dev.ucp.shopping.ap2_mandate';

    /** OAuth 2.0 authorization to act on a user's behalf. */
    public const IDENTITY_LINKING = 'dev.ucp.common.identity_linking';

    /** Catalog search operation. */
    public const CATALOG_SEARCH = 'dev.ucp.shopping.catalog.search';

    /** Catalog lookup operation. */
    public const CATALOG_LOOKUP = 'dev.ucp.shopping.catalog.lookup';

    private function __construct()
    {
        // Identifier registry — not instantiable.
    }
}
