# Changelog

All notable changes to `ucp-laravel` are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [0.3.0] - 2026-05-21

Phase 3 — Order, Identity Linking & AP2 Mandates.

### Added

- Order capability (`dev.ucp.shopping.order`): `GET /orders/{id}` backed by the
  `OrderProvider` contract, and `OrderWebhookDispatcher` for pushing signed
  order-lifecycle webhooks to the platform.
- Identity Linking capability (`dev.ucp.common.identity_linking`): the OAuth 2.0
  discovery documents at `/.well-known/oauth-authorization-server` and
  `/.well-known/oauth-protected-resource`, backed by the `IdentityLinkProvider`
  contract. The OAuth server itself stays in the host application.
- AP2 Mandates extension (`dev.ucp.shopping.ap2_mandate`): the `Ap2` checkout block
  and a `MessageSigner` contract for ES256 signing and verification.
- `OrderLineItemStatus` enum and the DTOs `Order`, `OrderLineItem`,
  `AuthorizationServerMetadata`, `ProtectedResourceMetadata`, `Ap2`.
- `order_provider`, `identity_provider` and `message_signer` config keys, plus the
  `order` and `identity` config blocks.

### Changed

- `CheckoutSession` carries an optional `ap2` block; `PaymentSelection` carries the
  AP2 `checkout_mandate`.
- The `Order` DTO is now the full Order-capability object (`checkout_id`,
  `permalink_url`, line items, totals) — previously a lightweight reference.

## [0.2.0] - 2026-05-21

Phase 2 — Cart & Checkout.

### Added

- Cart capability (`dev.ucp.shopping.cart`): `POST /carts`, `GET`/`PUT /carts/{id}`
  and `POST /carts/{id}/cancel`, backed by the `CartProvider` contract.
- Checkout capability (`dev.ucp.shopping.checkout`): create, retrieve, update,
  complete and cancel checkout sessions, backed by the `CheckoutProvider` contract.
- Discount (`dev.ucp.shopping.discount`) and Fulfillment
  (`dev.ucp.shopping.fulfillment`) extensions, applied through cart and checkout
  updates.
- `CheckoutStatus` enum and the Phase 2 DTOs — `Cart`, `CheckoutSession`, `LineItem`,
  `Total`, `Buyer`, `Address`, `Discounts`, `AppliedDiscount`, `Fulfillment`,
  `FulfillmentOption`, `FulfillmentGroup`, `PaymentInstrument`, `Order`, plus the
  `CartDraft` / `CheckoutDraft` / `PaymentSelection` request DTOs.
- `cart_provider` and `checkout_provider` config keys, and a `payment_handlers`
  manifest section.

### Changed

- The discovery manifest advertises a capability only when its backing provider is
  configured — it no longer claims a capability the application cannot serve.

## [0.1.0] - 2026-05-20

Initial release — **Phase 1: Discovery**.

### Added

- `/.well-known/ucp` discovery manifest endpoint, built by `ManifestBuilder`
  from configuration and resolvable per-tenant via `Ucp::resolveManifestUsing()`.
- Catalog capability (`dev.ucp.shopping.catalog`):
  - `POST /catalog/search` — query + filter products.
  - `POST /catalog/lookup` — fetch products by ID.
  - `POST /catalog/product` — full product detail with variant narrowing.
- `CatalogProvider` contract — the single integration surface a host
  application implements to map its own product model onto the UCP schema.
- Typed, immutable DTOs: `Product`, `Variant`, `Money`, `PriceRange`,
  `Media`, `ProductOption`, `SelectedOption`, `Availability`, `RequestContext`,
  `SearchQuery`, `SearchResult`, `Pagination`.
- `UcpAgent` middleware — parses the `UCP-Agent` request header (RFC 8941).
- Targets UCP specification version `2026-04-08`.

[Unreleased]: https://github.com/tcgunel/ucp-laravel/compare/v0.3.0...HEAD
[0.3.0]: https://github.com/tcgunel/ucp-laravel/compare/v0.2.0...v0.3.0
[0.2.0]: https://github.com/tcgunel/ucp-laravel/compare/v0.1.0...v0.2.0
[0.1.0]: https://github.com/tcgunel/ucp-laravel/releases/tag/v0.1.0
