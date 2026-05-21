# Discovery manifest reference

The discovery manifest is the first thing a UCP agent fetches. It is served at the fixed
well-known path `/.well-known/ucp`, is public and unauthenticated, and is cacheable.

## Example

A manifest for a store at `https://store.example.com` with the catalog and checkout
providers configured:

```json
{
  "ucp": {
    "version": "2026-04-08",
    "services": {
      "dev.ucp.shopping": [
        {
          "version": "2026-04-08",
          "spec": "https://ucp.dev/2026-04-08/specification/",
          "transport": "rest",
          "endpoint": "https://store.example.com"
        }
      ]
    },
    "capabilities": {
      "dev.ucp.shopping.catalog": [
        {
          "version": "2026-04-08",
          "spec": "https://ucp.dev/2026-04-08/specification/catalog/",
          "schema": "https://ucp.dev/2026-04-08/schemas/shopping/catalog.json"
        }
      ],
      "dev.ucp.shopping.checkout": [
        {
          "version": "2026-04-08",
          "spec": "https://ucp.dev/2026-04-08/specification/checkout/",
          "schema": "https://ucp.dev/2026-04-08/schemas/shopping/checkout.json"
        }
      ]
    }
  },
  "signing_keys": []
}
```

## Fields

### `ucp.version`

The UCP specification revision (calendar-versioned `YYYY-MM-DD`). From `config('ucp.version')`.

### `ucp.services`

A map of service name → declarations, each with `version`, `spec`, `transport` and an
`endpoint` derived from the **request host** + `config('ucp.route.prefix')`. Capability
endpoint paths are relative to `endpoint`.

### `ucp.capabilities`

A map of capability identifier → declarations, built from `config('ucp.capabilities')` —
`catalog`, `cart`, `checkout`, `discount`, `fulfillment`, `order`, `identity_linking`
and `ap2_mandate`. Each declaration publishes the capability `version`, `spec` URL and
`schema` URL; extension capabilities (discount, fulfillment, ap2_mandate) also carry an
`extends` reference.

A capability is included **only when its backing provider is configured** — see
[configuration.md](configuration.md#providers). With no providers configured,
`capabilities` is an empty object. This keeps the manifest honest: it never advertises a
capability the application cannot serve.

### `ucp.payment_handlers`

Present only when `config('ucp.payment_handlers')` is non-empty. Declares how agents
collect payment instruments (Google Pay, a hosted card form, …), keyed by handler name.

### `signing_keys`

An array of public keys in JWK form (EC, P-256) that agents use to verify signed
messages from your server — order webhooks (RFC 9421) and AP2 merchant authorizations
(JWS):

```json
{
  "kid": "key-2026", "kty": "EC", "crv": "P-256",
  "x": "…", "y": "…", "use": "sig", "alg": "ES256"
}
```

Empty by default. Populate it via `config('ucp.signing_keys')` once you ship the Order
or AP2 capabilities.

### `organization` (optional)

Emitted only when `config('ucp.organization.name')` is set:

```json
{ "organization": { "name": "Kuyumcu A", "url": "https://kuyumcu-a.com" } }
```

The core `2026-04-08` manifest is `ucp` + `signing_keys`. `organization` is
supplementary metadata that some agent crawlers also read — keep it `null` for a
strictly minimal manifest.

## Related well-known documents

Identity Linking publishes two further discovery documents at fixed well-known paths,
served independently of this manifest:

- `/.well-known/oauth-authorization-server` — OAuth 2.0 authorization server metadata.
- `/.well-known/oauth-protected-resource` — OAuth 2.0 protected resource metadata.

See [order-and-identity.md](order-and-identity.md).

## HTTP headers

| Header | Value |
|--------|-------|
| `Content-Type` | `application/json` |
| `Cache-Control` | `public, max-age={ucp.manifest.cache_max_age}` (minimum 60) |

The manifest must be reachable over HTTPS with no redirects.

## Customizing the manifest

`ManifestBuilder` builds the manifest from config. To rewrite it per request — the hook
for multi-tenant metadata — register a resolver:

```php
use Tcgunel\Ucp\Ucp;

Ucp::resolveManifestUsing(function (array $manifest, $request) {
    // inspect $request, mutate $manifest
    return $manifest;
});
```

See [multi-tenancy.md](multi-tenancy.md).

## Validating

- `curl -s https://your-app.test/.well-known/ucp` and confirm valid JSON.
- Confirm the `endpoint` matches the host you expect.
- Confirm only the capabilities you have wired up appear under `capabilities`.
- Third-party UCP manifest validators exist; treat their schema as advisory, since the
  specification is still evolving. The authority is [ucp.dev](https://ucp.dev).
