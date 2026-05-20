<?php

declare(strict_types=1);

use Tcgunel\Ucp\Cart\NullCartProvider;
use Tcgunel\Ucp\Catalog\NullCatalogProvider;
use Tcgunel\Ucp\Checkout\NullCheckoutProvider;
use Tcgunel\Ucp\Support\Capability;

return [

    /*
    |--------------------------------------------------------------------------
    | UCP Specification Version
    |--------------------------------------------------------------------------
    |
    | The Universal Commerce Protocol revision this package targets. UCP uses
    | calendar versioning (YYYY-MM-DD). It is echoed in the discovery manifest
    | and in the "ucp" envelope of every response. Verify against ucp.dev
    | before pinning a newer value.
    |
    */

    'version' => '2026-04-08',

    /*
    |--------------------------------------------------------------------------
    | Providers
    |--------------------------------------------------------------------------
    |
    | The classes that map your application onto the UCP capability contracts.
    | Each MUST implement the matching interface in Tcgunel\Ucp\Contracts.
    |
    | The Null* defaults are inert: a capability whose provider is still its
    | Null default is NOT advertised in the discovery manifest, so the package
    | is safe to install before you wire each capability up.
    |
    |   catalog_provider  - product discovery   (CatalogProvider)
    |   cart_provider     - basket sessions     (CartProvider)
    |   checkout_provider - checkout sessions   (CheckoutProvider)
    |
    */

    'catalog_provider' => NullCatalogProvider::class,

    'cart_provider' => NullCartProvider::class,

    'checkout_provider' => NullCheckoutProvider::class,

    /*
    |--------------------------------------------------------------------------
    | Routing
    |--------------------------------------------------------------------------
    |
    | register   - Let the package register its routes automatically. Disable
    |              this to mount routes/ucp.php inside your own route group
    |              (e.g. a tenant-scoped group). See docs/multi-tenancy.md.
    | prefix     - Path prefix for the capability endpoints. The discovery
    |              manifest always lives at the fixed path "/.well-known/ucp".
    | domain     - Optional route domain constraint.
    | middleware - Middleware applied to the manifest and capability endpoints.
    |              Do not add authentication middleware — the manifest must
    |              stay publicly reachable.
    |
    */

    'route' => [
        'register' => true,
        'prefix' => env('UCP_ROUTE_PREFIX', ''),
        'domain' => env('UCP_ROUTE_DOMAIN'),
        'middleware' => ['api'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Discovery Manifest
    |--------------------------------------------------------------------------
    |
    | cache_max_age - Seconds for the manifest's Cache-Control header. UCP
    |                 requires a publicly cacheable manifest (max-age >= 60).
    |
    */

    'manifest' => [
        'cache_max_age' => 3600,
    ],

    /*
    |--------------------------------------------------------------------------
    | Shopping Service
    |--------------------------------------------------------------------------
    |
    | The UCP service entry advertised in the manifest. Capabilities bind to
    | this service's transport + endpoint. The endpoint URL is derived from the
    | incoming request host so multi-domain / multi-tenant apps work unchanged.
    |
    */

    'service' => [
        'name' => 'dev.ucp.shopping',
        'spec' => 'https://ucp.dev/2026-04-08/specification/',
    ],

    /*
    |--------------------------------------------------------------------------
    | Capabilities
    |--------------------------------------------------------------------------
    |
    | The UCP capabilities this package can serve. Each is published in the
    | discovery manifest with its spec + schema URL so agents can negotiate
    | versions. A capability is advertised ONLY when its backing provider is
    | configured (see "Providers" above) — discount and fulfillment ride on
    | the checkout provider.
    |
    | Remove an entry to suppress it entirely, regardless of provider state.
    |
    */

    'capabilities' => [
        Capability::CATALOG => [
            'version' => '2026-04-08',
            'spec' => 'https://ucp.dev/2026-04-08/specification/catalog/',
            'schema' => 'https://ucp.dev/2026-04-08/schemas/shopping/catalog.json',
        ],
        Capability::CART => [
            'version' => '2026-04-08',
            'spec' => 'https://ucp.dev/2026-04-08/specification/cart/',
            'schema' => 'https://ucp.dev/2026-04-08/schemas/shopping/cart.json',
        ],
        Capability::CHECKOUT => [
            'version' => '2026-04-08',
            'spec' => 'https://ucp.dev/2026-04-08/specification/checkout/',
            'schema' => 'https://ucp.dev/2026-04-08/schemas/shopping/checkout.json',
        ],
        Capability::DISCOUNT => [
            'version' => '2026-04-08',
            'spec' => 'https://ucp.dev/2026-04-08/specification/discount/',
            'schema' => 'https://ucp.dev/2026-04-08/schemas/shopping/discount.json',
            'extends' => [Capability::CART, Capability::CHECKOUT],
        ],
        Capability::FULFILLMENT => [
            'version' => '2026-04-08',
            'spec' => 'https://ucp.dev/2026-04-08/specification/fulfillment/',
            'schema' => 'https://ucp.dev/2026-04-08/schemas/shopping/fulfillment.json',
            'extends' => Capability::CHECKOUT,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Payment Handlers
    |--------------------------------------------------------------------------
    |
    | Payment handlers advertised in the manifest so agents know how payment
    | instruments are collected (Google Pay, a hosted card form, and so on).
    | Keyed by handler name; each value is a list of declarations:
    |
    |   'google_pay' => [[
    |       'id'      => 'gpay_default',
    |       'version' => '2026-04-08',
    |       'spec'    => 'https://ucp.dev/2026-04-08/specification/payment/',
    |       'config'  => [ ... handler-specific config ... ],
    |   ]],
    |
    | Leave empty until you ship checkout completion. See docs/roadmap.md for
    | the AP2 vs. hosted hand-off discussion.
    |
    */

    'payment_handlers' => [],

    /*
    |--------------------------------------------------------------------------
    | Organization (optional)
    |--------------------------------------------------------------------------
    |
    | Business identity. The core 2026-04-08 manifest is "ucp" + "signing_keys";
    | "organization" is supplementary metadata that some agent crawlers (e.g.
    | Google) also read. It is emitted ONLY when "name" is set below — leave it
    | null to keep a strictly minimal manifest. Verify against your target
    | agent's requirements.
    |
    */

    'organization' => [
        'name' => null,
        'url' => null,
        'logo' => null,
        'description' => null,
    ],

    /*
    |--------------------------------------------------------------------------
    | Signing Keys
    |--------------------------------------------------------------------------
    |
    | Public keys (JWK, EC P-256) that agents use to verify signed messages
    | from your server. Recommended once you ship checkout completion and
    | order webhooks. Each entry:
    | ['kid' => ..., 'kty' => 'EC', 'crv' => 'P-256', 'x' => ..., 'y' => ...,
    |  'use' => 'sig', 'alg' => 'ES256']. See docs/manifest-reference.md.
    |
    */

    'signing_keys' => [],

];
