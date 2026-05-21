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

The classes that back each UCP capability. Each must implement the matching contract in
`Tcgunel\Ucp\Contracts`.

| Key | Contract | Guide |
|-----|----------|-------|
| `catalog_provider` | `CatalogProvider` | [catalog-provider.md](catalog-provider.md) |
| `cart_provider` | `CartProvider` | [checkout-provider.md](checkout-provider.md) |
| `checkout_provider` | `CheckoutProvider` | [checkout-provider.md](checkout-provider.md) |
| `order_provider` | `OrderProvider` | [order-and-identity.md](order-and-identity.md) |
| `identity_provider` | `IdentityLinkProvider` | [order-and-identity.md](order-and-identity.md) |
| `message_signer` | `MessageSigner` | [order-and-identity.md](order-and-identity.md) |

```php
'catalog_provider'  => \App\Ucp\EloquentCatalogProvider::class,
'cart_provider'     => \App\Ucp\EloquentCartProvider::class,
'checkout_provider' => \App\Ucp\EloquentCheckoutProvider::class,
'order_provider'    => \App\Ucp\EloquentOrderProvider::class,
'message_signer'    => \App\Ucp\OpensslMessageSigner::class,
```

`catalog_provider`, `cart_provider`, `checkout_provider`, `order_provider` and
`message_signer` default to inert `Null*` classes; `identity_provider` defaults to the
config-backed `ConfigIdentityLinkProvider`. A capability whose provider is still its
default is **not advertised** in the discovery manifest, so the package is safe to
install before you wire each capability up. A misconfigured value throws
`Tcgunel\Ucp\Exceptions\UcpException` the first time that capability is resolved.

## `route`

| Key | Type | Default | Purpose |
|-----|------|---------|---------|
| `route.register` | `bool` | `true` | Register the UCP routes automatically. Set `false` to mount them yourself — see [multi-tenancy.md](multi-tenancy.md). |
| `route.prefix` | `string` | `''` (`UCP_ROUTE_PREFIX`) | Path prefix for the capability endpoints. The manifest and OAuth metadata stay at fixed well-known paths. |
| `route.domain` | `?string` | `null` (`UCP_ROUTE_DOMAIN`) | Optional domain constraint for all UCP routes. |
| `route.middleware` | `array` | `['api']` | Middleware applied to the well-known documents and the capability endpoints. |

> The middleware stack covers the manifest and OAuth metadata too, so adding
> tenancy-initialization middleware here makes the whole UCP surface tenant-aware. Do
> **not** add authentication middleware — those documents must stay publicly reachable.

## `manifest`

| Key | Type | Default | Purpose |
|-----|------|---------|---------|
| `manifest.cache_max_age` | `int` | `3600` | Seconds for the manifest's `Cache-Control` header. UCP requires `max-age >= 60`; smaller values are raised to 60. |

## `service`

The UCP service entry advertised in the manifest — `service.name` and `service.spec`.
The service `endpoint` is derived from the request host, so multi-domain and
multi-tenant apps need no extra wiring.

## `capabilities`

The capabilities the package can serve. Each entry publishes its `spec` and `schema`
URL (and, for the extensions, an `extends` reference). A capability is advertised in the
manifest **only when its backing provider is configured**. Remove an entry to suppress
it entirely.

## `payment_handlers`

- **Type:** `array` — **Default:** `[]`

Payment handlers advertised in the manifest so agents know how payment instruments are
collected (Google Pay, a hosted card form, …). Keyed by handler name. See
[checkout-provider.md](checkout-provider.md).

## `order`

| Key | Type | Default | Purpose |
|-----|------|---------|---------|
| `order.webhook_url` | `?string` | `null` (`UCP_ORDER_WEBHOOK_URL`) | The platform's webhook URL. `OrderWebhookDispatcher` signs and POSTs order-lifecycle events here. |

See [order-and-identity.md](order-and-identity.md).

## `identity`

The OAuth 2.0 metadata for UCP Identity Linking. The package serves only the discovery
documents — point these at your application's OAuth server (e.g. Laravel Passport). The
capability is advertised only when `issuer` is set.

| Key | Type | Purpose |
|-----|------|---------|
| `identity.issuer` | `?string` | OAuth issuer identifier (`UCP_IDENTITY_ISSUER`) |
| `identity.authorization_endpoint` | `?string` | `/oauth2/authorize` URL |
| `identity.token_endpoint` | `?string` | `/oauth2/token` URL |
| `identity.revocation_endpoint` | `?string` | `/oauth2/revoke` URL |
| `identity.jwks_uri` | `?string` | JWKS URL |
| `identity.scopes_supported` | `list<string>` | UCP scopes the server issues |

## `organization`

- **Type:** `array` — **Default:** all `null`

Optional business identity (`name`, `url`, `logo`, `description`). Emitted in the
manifest only when `name` is set, so the default manifest stays strictly minimal.

## `signing_keys`

- **Type:** `array` — **Default:** `[]`

Public keys (JWK, EC P-256) agents use to verify signed messages from your server —
order webhooks and AP2 merchant authorizations. See
[manifest-reference.md](manifest-reference.md).
