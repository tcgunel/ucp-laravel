# Configuration

All settings live in `config/ucp.php`. Publish it with:

```bash
php artisan vendor:publish --tag=ucp-config
```

The package works without publishing — every key below has a default.

## `version`

- **Type:** `string` — **Default:** `'2026-04-08'`

The UCP specification revision the package targets. UCP uses calendar versioning
(`YYYY-MM-DD`). It is echoed in the discovery manifest and in the `ucp` envelope of
every response. Verify against [ucp.dev](https://ucp.dev) before pinning a newer value.

## `catalog_provider`

- **Type:** `class-string` — **Default:** `NullCatalogProvider::class`

The class that maps your products onto the UCP catalog schema. It **must** implement
`Tcgunel\Ucp\Contracts\CatalogProvider`. The default returns empty results so the
package is safe to install before you wire it up. See
[catalog-provider.md](catalog-provider.md).

```php
'catalog_provider' => \App\Ucp\EloquentCatalogProvider::class,
```

A misconfigured value throws `Tcgunel\Ucp\Exceptions\UcpException` with a clear message
the first time the catalog is hit.

## `route`

| Key | Type | Default | Purpose |
|-----|------|---------|---------|
| `route.register` | `bool` | `true` | Register the UCP routes automatically. Set `false` to mount them yourself — see [multi-tenancy.md](multi-tenancy.md). |
| `route.prefix` | `string` | `''` (`UCP_ROUTE_PREFIX`) | Path prefix for the **catalog** endpoints. The manifest is always at `/.well-known/ucp`. |
| `route.domain` | `?string` | `null` (`UCP_ROUTE_DOMAIN`) | Optional domain constraint for all UCP routes. |
| `route.middleware` | `array` | `['api']` | Middleware applied to **both** the manifest and the catalog endpoints. |

> The middleware stack covers the manifest too, so adding tenancy-initialization
> middleware here makes the whole UCP surface tenant-aware. Do **not** add
> authentication middleware — the manifest must stay publicly reachable.

## `manifest`

| Key | Type | Default | Purpose |
|-----|------|---------|---------|
| `manifest.cache_max_age` | `int` | `3600` | Seconds for the manifest's `Cache-Control: public, max-age=…` header. UCP requires `max-age >= 60`; smaller values are raised to 60. |

## `service`

The UCP service entry advertised in the manifest. Capabilities bind to its transport
and endpoint.

| Key | Type | Default |
|-----|------|---------|
| `service.name` | `string` | `'dev.ucp.shopping'` |
| `service.spec` | `string` | `'https://ucp.dev/2026-04-08/specification/'` |

The service `endpoint` is **not** configured — it is derived from the incoming request
host, so multi-domain and multi-tenant apps need no extra wiring.

## `capabilities`

The capabilities advertised in the manifest. Phase 1 ships the Catalog capability. Each
entry publishes its `spec` and `schema` URL so agents can negotiate versions.

```php
'capabilities' => [
    \Tcgunel\Ucp\Support\Capability::CATALOG => [
        'version' => '2026-04-08',
        'spec'    => 'https://ucp.dev/2026-04-08/specification/catalog/',
        'schema'  => 'https://ucp.dev/2026-04-08/schemas/shopping/catalog.json',
    ],
],
```

## `organization`

- **Type:** `array` — **Default:** all `null`

Optional business identity (`name`, `url`, `logo`, `description`). The core
`2026-04-08` manifest is `ucp` + `signing_keys`; `organization` is supplementary
metadata that some agent crawlers also read. It is emitted **only when `name` is set**,
so the default manifest stays strictly minimal.

## `signing_keys`

- **Type:** `array` — **Default:** `[]`

Public keys (JWK, EC P-256) agents use to verify signed messages from your server.
Required once you ship write capabilities (checkout, order webhooks) — **not** required
for the read-only Phase 1 catalog. See [manifest-reference.md](manifest-reference.md).
