# Discovery manifest reference

The discovery manifest is the first thing a UCP agent fetches. It is served at the fixed
well-known path `/.well-known/ucp`, is public and unauthenticated, and is cacheable.

## Example

A default Phase 1 manifest for a store at `https://store.example.com`:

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

A map of service name → declarations. Each declaration carries:

| Field | Source |
|-------|--------|
| `version` | `config('ucp.version')` |
| `spec` | `config('ucp.service.spec')` |
| `transport` | `rest` (Phase 1) |
| `endpoint` | Derived from the **request host** + `config('ucp.route.prefix')` |

Catalog endpoint paths (`/catalog/search`, …) are relative to `endpoint`.

### `ucp.capabilities`

A map of capability identifier → declarations, built from `config('ucp.capabilities')`.
Each declaration publishes the capability `version`, `spec` URL and `schema` URL so an
agent can negotiate versions. Phase 1 declares `dev.ucp.shopping.catalog`.

### `signing_keys`

An array of public keys in JWK form (EC, P-256) that agents use to verify signed
messages from your server:

```json
{
  "kid": "key-2026", "kty": "EC", "crv": "P-256",
  "x": "…", "y": "…", "use": "sig", "alg": "ES256"
}
```

Empty for Phase 1 — the read-only catalog is not signed. Signing keys become relevant
when you ship write capabilities (checkout, order webhooks). Populate them via
`config('ucp.signing_keys')`.

### `organization` (optional)

Emitted only when `config('ucp.organization.name')` is set:

```json
{
  "organization": { "name": "Kuyumcu A", "url": "https://kuyumcu-a.com" }
}
```

The core `2026-04-08` manifest is `ucp` + `signing_keys`. `organization` is
supplementary metadata that some agent crawlers also read — keep it `null` for a
strictly minimal manifest.

## HTTP headers

| Header | Value |
|--------|-------|
| `Content-Type` | `application/json` |
| `Cache-Control` | `public, max-age={ucp.manifest.cache_max_age}` (minimum 60) |

The manifest must be reachable over HTTPS with no redirects.

## Customizing the manifest

`ManifestBuilder` builds the manifest from config. To rewrite it per request — the
hook for multi-tenant metadata — register a resolver:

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
- Third-party UCP manifest validators exist; treat their schema as advisory, since the
  specification is still evolving. The authority is [ucp.dev](https://ucp.dev).
