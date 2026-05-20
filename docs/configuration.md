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

## Providers

- **Types:** `class-string` each

The classes that back each UCP capability. Each must implement the matching contract in
`Tcgunel\Ucp\Contracts`.

| Key | Contract | Guide |
|-----|----------|-------|
| `catalog_provider` | `CatalogProvider` | [catalog-provider.md](catalog-provider.md) |
| `cart_provider` | `CartProvider` | [checkout-provider.md](checkout-provider.md) |
| `checkout_provider` | `CheckoutProvider` | [checkout-provider.md](checkout-provider.md) |

```php
'catalog_provider'  => \App\Ucp\EloquentCatalogProvider::class,
'cart_provider'     => \App\Ucp\EloquentCartProvider::class,
'checkout_provider' => \App\Ucp\EloquentCheckoutProvider::class,
```

Each defaults to an inert `Null*` provider. A capability whose provider is still its
`Null*` default is **not advertised** in the discovery manifest, so the package is safe
to install before you wire each capability up. A misconfigured value (a class that does
not implement the contract) throws `Tcgunel\Ucp\Exceptions\UcpException` with a clear
message the first time that capability is resolved.

## `route`

| Key | Type | Default | Purpose |
|-----|------|---------|---------|
| `route.register` | `bool` | `true` | Register the UCP routes automatically. Set `false` to mount them yourself — see [multi-tenancy.md](multi-tenancy.md). |
| `route.prefix` | `string` | `''` (`UCP_ROUTE_PREFIX`) | Path prefix for the capability endpoints. The manifest is always at `/.well-known/ucp`. |
| `route.domain` | `?string` | `null` (`UCP_ROUTE_DOMAIN`) | Optional domain constraint for all UCP routes. |
| `route.middleware` | `array` | `['api']` | Middleware applied to **both** the manifest and the capability endpoints. |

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

The capabilities the package can serve — `catalog`, `cart`, `checkout`, `discount` and
`fulfillment`. Each entry publishes its `spec` and `schema` URL (and, for the
extensions, an `extends` reference) so agents can negotiate versions.

A capability is advertised in the manifest **only when its backing provider is
configured** (discount and fulfillment ride on the cart/checkout providers). Remove an
entry to suppress it entirely, regardless of provider state.

## `payment_handlers`

- **Type:** `array` — **Default:** `[]`

Payment handlers advertised in the manifest so agents know how payment instruments are
collected (Google Pay, a hosted card form, and so on). Keyed by handler name; each
value is a list of declarations:

```php
'payment_handlers' => [
    'google_pay' => [[
        'id'      => 'gpay_default',
        'version' => '2026-04-08',
        'spec'    => 'https://ucp.dev/2026-04-08/specification/payment/',
        'config'  => [/* handler-specific config */],
    ]],
],
```

Leave empty until you ship checkout completion. See [roadmap.md](roadmap.md) for the
AP2 vs. hosted hand-off discussion.

## `organization`

- **Type:** `array` — **Default:** all `null`

Optional business identity (`name`, `url`, `logo`, `description`). The core
`2026-04-08` manifest is `ucp` + `signing_keys`; `organization` is supplementary
metadata that some agent crawlers also read. It is emitted **only when `name` is set**,
so the default manifest stays strictly minimal.

## `signing_keys`

- **Type:** `array` — **Default:** `[]`

Public keys (JWK, EC P-256) agents use to verify signed messages from your server.
Recommended once you ship checkout completion and order webhooks. See
[manifest-reference.md](manifest-reference.md).
