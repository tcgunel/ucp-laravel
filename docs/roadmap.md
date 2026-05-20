# Roadmap

`ucp-laravel` is delivered in phases. Each phase is independently useful and shippable.

## Phase 1 — Discovery ✅

Shipped in v0.x.

- `/.well-known/ucp` discovery manifest.
- Catalog capability (`dev.ucp.shopping.catalog`) — search, lookup, product detail.
- `CatalogProvider` contract and typed DTOs.

Phase 1 is read-only and unauthenticated — no payment surface — so it is safe to ship
immediately. It makes a storefront discoverable to AI shopping agents.

## Phase 2 — Cart & Checkout 🗺️

Planned.

- Cart capability (`dev.ucp.shopping.cart`) — basket building.
- Checkout capability (`dev.ucp.shopping.checkout`) — checkout sessions:
  `POST /checkout-sessions`, `PUT /checkout-sessions/{id}`, with tax and totals.
- Discount (`dev.ucp.shopping.discount`) and Fulfillment
  (`dev.ucp.shopping.fulfillment`) extensions.
- A `CheckoutProvider` contract, mirroring the Phase 1 design.

### The payment hand-off

UCP's native payment flow assumes tokenized, AP2-style payment authorization. Payment
service providers that do not yet support it can use UCP's **embedded (iframe)
checkout**: the agent builds the cart through the checkout capability, then hands the
shopper off to your existing hosted payment page.

Phase 2 will support this hand-off path, so a store can offer agentic checkout without
waiting for its PSP to implement AP2.

## Phase 3 — Orders & Payments 🗺️

Planned.

- Order capability (`dev.ucp.shopping.order`) — webhook-based order lifecycle updates,
  wired to your domain events.
- Identity Linking (`dev.ucp.common.identity_linking`) — OAuth 2.0 authorization for an
  agent to act on a user's behalf.
- AP2 mandates (`dev.ucp.shopping.ap2_mandate`) — cryptographic payment authorization,
  including signing-key management in the manifest.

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
