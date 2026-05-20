# Roadmap

`ucp-laravel` is delivered in phases. Each phase is independently useful and shippable.

## Phase 1 — Discovery ✅

Shipped in `0.1.0`.

- `/.well-known/ucp` discovery manifest.
- Catalog capability (`dev.ucp.shopping.catalog`) — search, lookup, product detail.

## Phase 2 — Cart & Checkout ✅

Shipped in `0.2.0`.

- Cart capability (`dev.ucp.shopping.cart`).
- Checkout capability (`dev.ucp.shopping.checkout`) — create, retrieve, update,
  complete and cancel checkout sessions.
- Discount (`dev.ucp.shopping.discount`) and Fulfillment
  (`dev.ucp.shopping.fulfillment`) extensions.
- `CartProvider` and `CheckoutProvider` contracts — the host owns persistence and all
  business logic.

### The payment hand-off

Phase 2 does not capture payment. `CheckoutProvider::complete()` is yours to implement,
and the recommended path today is the **hosted hand-off**: return a session with a
`continue_url` pointing at your existing payment page, and the agent sends the shopper
there. This works with any payment provider — including Turkish PSPs (PayTR, İyzico and
others) that do not yet speak AP2.

## Phase 3 — Orders & Agent Payments 🗺️

Planned.

- Order capability (`dev.ucp.shopping.order`) — webhook-based order lifecycle updates,
  wired to your domain events.
- Identity Linking (`dev.ucp.common.identity_linking`) — OAuth 2.0 authorization for an
  agent to act on a user's behalf.
- AP2 mandates (`dev.ucp.shopping.ap2_mandate`) — cryptographic agent-authorized
  payments, including signing-key management in the manifest.

Phase 3 depends on a payment provider that supports tokenized / AP2 flows, or a global
PSP integration. Adopt it once that path is available in your market.

## Versioning

The package follows [Semantic Versioning](https://semver.org). Until `1.0.0` the API
may change between minor versions as the UCP specification settles. The targeted UCP
spec revision is recorded in `config('ucp.version')` and the
[CHANGELOG](../CHANGELOG.md).

## Specification tracking

UCP is young; its schemas continue to move. When the specification publishes a new
revision, the package will:

1. Add support for the new `version` value.
2. Keep the previous revision available where the manifest's version negotiation allows.
3. Document the delta in the changelog.

The authority for the protocol is always [ucp.dev](https://ucp.dev).
