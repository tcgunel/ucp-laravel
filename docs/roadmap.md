# Roadmap

`ucp-laravel` was delivered in three phases. As of `0.3.0` it implements the full UCP
`2026-04-08` shopping capability surface over the REST binding.

## Phase 1 — Discovery ✅ (`0.1.0`)

The `/.well-known/ucp` discovery manifest and the Catalog capability.

## Phase 2 — Cart & Checkout ✅ (`0.2.0`)

The Cart and Checkout capabilities, with the Discount and Fulfillment extensions.

## Phase 3 — Order, Identity & Payments ✅ (`0.3.0`)

- Order capability — `GET /orders/{id}` and signed order-lifecycle webhooks.
- Identity Linking — the OAuth 2.0 discovery documents. The OAuth server itself stays
  in the host application (e.g. Laravel Passport).
- AP2 Mandates extension — the `ap2` checkout block and the `MessageSigner` contract.

## Beyond 0.3 🗺️

- **Transport bindings.** The package implements the UCP REST binding. The MCP and A2A
  bindings of the same capabilities are candidates for a future release.
- **Reference implementations.** Optional, separately-installable helpers — an
  openssl-backed `MessageSigner`, a Passport-backed `IdentityLinkProvider` — so common
  setups need no host crypto or OAuth glue code.
- **Specification tracking.** See below.

## Versioning

The package follows [Semantic Versioning](https://semver.org). Until `1.0.0` the API
may change between minor versions as the UCP specification settles. The targeted UCP
spec revision is recorded in `config('ucp.version')` and the [CHANGELOG](../CHANGELOG.md).

## Specification tracking

UCP is young; its schemas continue to move. When the specification publishes a new
revision, the package will:

1. Add support for the new `version` value.
2. Keep the previous revision available where the manifest's version negotiation allows.
3. Document the delta in the changelog.

The authority for the protocol is always [ucp.dev](https://ucp.dev).
