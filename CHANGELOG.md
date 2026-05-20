# Changelog

All notable changes to `ucp-laravel` are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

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

[Unreleased]: https://github.com/tcgunel/ucp-laravel/compare/v0.1.0...HEAD
[0.1.0]: https://github.com/tcgunel/ucp-laravel/releases/tag/v0.1.0
