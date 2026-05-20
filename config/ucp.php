<?php

declare(strict_types=1);

use Tcgunel\Ucp\Catalog\NullCatalogProvider;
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
    | Catalog Provider
    |--------------------------------------------------------------------------
    |
    | The class that maps your application's products onto the UCP catalog
    | schema. It MUST implement Tcgunel\Ucp\Contracts\CatalogProvider.
    |
    | The default returns empty results, so the package is safe to install
    | before you wire it up. See docs/catalog-provider.md.
    |
    */

    'catalog_provider' => NullCatalogProvider::class,

    /*
    |--------------------------------------------------------------------------
    | Routing
    |--------------------------------------------------------------------------
    |
    | register   - Let the package register its routes automatically. Disable
    |              this to mount routes/ucp.php inside your own route group
    |              (e.g. a tenant-scoped group). See docs/multi-tenancy.md.
    | prefix     - Path prefix for the catalog endpoints. The discovery
    |              manifest always lives at the fixed path "/.well-known/ucp".
    | domain     - Optional route domain constraint.
    | middleware - Middleware applied to the catalog endpoints. The manifest
    |              endpoint is always public and unauthenticated.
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
    | The UCP capabilities advertised in the discovery manifest. Phase 1 ships
    | the Catalog capability (product discovery). Each entry is published with
    | its spec + schema URL so agents can negotiate versions.
    |
    */

    'capabilities' => [
        Capability::CATALOG => [
            'version' => '2026-04-08',
            'spec' => 'https://ucp.dev/2026-04-08/specification/catalog/',
            'schema' => 'https://ucp.dev/2026-04-08/schemas/shopping/catalog.json',
        ],
    ],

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
    | from your server. Required once you ship write capabilities (checkout,
    | order webhooks) — NOT required for the read-only catalog. Each entry:
    | ['kid' => ..., 'kty' => 'EC', 'crv' => 'P-256', 'x' => ..., 'y' => ...,
    |  'use' => 'sig', 'alg' => 'ES256']. See docs/manifest-reference.md.
    |
    */

    'signing_keys' => [],

];
