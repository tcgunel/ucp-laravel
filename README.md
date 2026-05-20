# UCP for Laravel

> Expose any Laravel storefront to AI shopping agents through Google's **Universal Commerce Protocol (UCP)**.

[![Tests](https://github.com/tcgunel/ucp-laravel/actions/workflows/tests.yml/badge.svg)](https://github.com/tcgunel/ucp-laravel/actions/workflows/tests.yml)
[![PHP](https://img.shields.io/badge/php-%5E8.2-777bb4)](https://www.php.net/)
[![Laravel](https://img.shields.io/badge/laravel-11%20%7C%2012%20%7C%2013-ff2d20)](https://laravel.com/)
[![License](https://img.shields.io/badge/license-MIT-green)](LICENSE)

The [Universal Commerce Protocol](https://ucp.dev) is the open standard — announced by
Google in January 2026 and developed with Shopify, Etsy, Wayfair, Target and Walmart —
that lets AI agents (Google AI Mode, Gemini, and others) discover and buy from a store
programmatically.

`ucp-laravel` makes your application **UCP-native**. You implement small per-capability
contracts that map your products and orders onto the UCP schema; the package serves the
discovery manifest, the capability endpoints, validation, and the response envelopes.

---

## Capabilities

| Capability | UCP identifier | Status |
|------------|----------------|--------|
| Discovery manifest | `/.well-known/ucp` | ✅ Shipped |
| Catalog — search / lookup / detail | `dev.ucp.shopping.catalog` | ✅ Shipped |
| Cart | `dev.ucp.shopping.cart` | ✅ Shipped |
| Checkout | `dev.ucp.shopping.checkout` | ✅ Shipped |
| Discount | `dev.ucp.shopping.discount` | ✅ Shipped |
| Fulfillment | `dev.ucp.shopping.fulfillment` | ✅ Shipped |
| Order webhooks | `dev.ucp.shopping.order` | 🗺️ [Roadmap](docs/roadmap.md) |
| Agent payments (AP2) | `dev.ucp.shopping.ap2_mandate` | 🗺️ [Roadmap](docs/roadmap.md) |

The package **never captures payment itself** — checkout completion is delegated to your
`CheckoutProvider`, which can hand off to a hosted payment page (`continue_url`) or, once
the AP2 extension lands, accept agent-authorized payments. It targets UCP specification
version **`2026-04-08`**.

> **Spec note.** UCP is young and its schemas are still moving. This package mirrors the
> `2026-04-08` revision; treat the JSON shapes as a faithful implementation, not a frozen
> guarantee. Verify against [ucp.dev](https://ucp.dev) before going to production.

---

## Requirements

- PHP 8.2+
- Laravel 11, 12 or 13

## Installation

Once published to Packagist:

```bash
composer require tcgunel/ucp-laravel
```

While the package is consumed privately across projects, add it as a path or VCS
repository — see [docs/installation.md](docs/installation.md).

Publish the config file (optional — the package works with sensible defaults):

```bash
php artisan vendor:publish --tag=ucp-config
```

The service provider is auto-discovered. Out of the box the UCP routes are live; each
capability stays dormant — and unadvertised in the manifest — until you configure its
provider.

## Quick start

Each capability is one contract. Start with **Catalog** — it is read-only and the
fastest to ship:

```php
namespace App\Ucp;

use App\Models\Product as Listing;
use Tcgunel\Ucp\Contracts\CatalogProvider;
use Tcgunel\Ucp\DTO\Availability;
use Tcgunel\Ucp\DTO\Money;
use Tcgunel\Ucp\DTO\PriceRange;
use Tcgunel\Ucp\DTO\Product;
use Tcgunel\Ucp\DTO\RequestContext;
use Tcgunel\Ucp\DTO\SearchQuery;
use Tcgunel\Ucp\DTO\SearchResult;
use Tcgunel\Ucp\DTO\Variant;

final class EloquentCatalogProvider implements CatalogProvider
{
    public function search(SearchQuery $query): SearchResult
    {
        $listings = Listing::query()
            ->when($query->hasQuery(), fn ($q) => $q->where('name', 'like', "%{$query->query}%"))
            ->limit($query->pagination->limit)
            ->get();

        return new SearchResult(products: $listings->map($this->toUcpProduct(...))->all());
    }

    public function lookup(array $ids, RequestContext $context): array
    {
        return Listing::query()->findMany($ids)->map($this->toUcpProduct(...))->all();
    }

    public function product(string $id, array $selected, array $preferences, RequestContext $context): ?Product
    {
        $listing = Listing::query()->find($id);

        return $listing instanceof Listing ? $this->toUcpProduct($listing) : null;
    }

    private function toUcpProduct(Listing $listing): Product
    {
        $price = new Money((int) $listing->price_in_kurus, 'TRY');

        return new Product(
            id: (string) $listing->id,
            title: $listing->name,
            description: $listing->description ?? '',
            priceRange: PriceRange::uniform($price),
            variants: [
                new Variant(
                    id: (string) $listing->id,
                    title: $listing->name,
                    price: $price,
                    availability: $listing->stock > 0
                        ? Availability::inStock($listing->stock)
                        : Availability::outOfStock(),
                ),
            ],
        );
    }
}
```

Register it:

```php
// config/ucp.php
'catalog_provider' => \App\Ucp\EloquentCatalogProvider::class,
```

**Cart and checkout** work the same way — implement `CartProvider` and
`CheckoutProvider`, register them under `cart_provider` / `checkout_provider`. See
[docs/checkout-provider.md](docs/checkout-provider.md).

## Endpoints

| Method & path | Capability |
|---------------|------------|
| `GET /.well-known/ucp` | discovery manifest |
| `POST /catalog/search` · `/catalog/lookup` · `/catalog/product` | Catalog |
| `POST /carts` · `GET·PUT /carts/{id}` · `POST /carts/{id}/cancel` | Cart |
| `POST /checkout-sessions` · `GET·PUT /checkout-sessions/{id}` | Checkout |
| `POST /checkout-sessions/{id}/complete` · `/cancel` | Checkout |

Catalog requests reject malformed input with `422`. For cart and checkout, **business
outcomes return `200` with a `messages[]` array** — the UCP convention — while only
protocol-level problems use HTTP error statuses.

## How it works

```
   AI shopping agent
          │
          ├── GET /.well-known/ucp ──► ManifestController ──► ManifestBuilder
          │                                                   (advertises only
          │                                                    configured capabilities)
          │
          └── POST /catalog/* · /carts/* · /checkout-sessions/* ──► capability controller
                                       (validate → DTO)              │
                                                                     ▼
                                              CatalogProvider · CartProvider · CheckoutProvider
                                                              ← YOUR CODE (your DB / orders)
```

The package owns the protocol — routing, the manifest, request validation, the `ucp`
response envelope, the JSON schema. Your application owns the data and the business
logic, through small contracts. Controllers stay thin; DTOs are immutable; every
capability is an interface — so a different product source or order backend is a
drop-in replacement.

## Configuration

`config/ucp.php` covers the spec version, the per-capability providers, route prefix /
domain / middleware, manifest caching, advertised capabilities, payment handlers and
signing keys. Every key is documented inline and in
[docs/configuration.md](docs/configuration.md).

## Multi-tenancy

The package is built for multi-tenant SaaS. Endpoint URLs in the manifest follow the
request host, so per-tenant domains work with zero extra wiring. For a distinct catalog,
cart, checkout and manifest per tenant, see [docs/multi-tenancy.md](docs/multi-tenancy.md).

## The UCP-Agent middleware

`Tcgunel\Ucp\Http\Middleware\UcpAgent` parses the `UCP-Agent` request header and exposes
the calling agent's profile URL on the request. It is optional — add it to
`ucp.route.middleware` when you want agent context for logging or analytics.

## Testing

```bash
composer test
```

The suite runs against [Orchestra Testbench](https://github.com/orchestral/testbench);
no host application is required.

## Code quality

| Tool | Command | Standard |
|------|---------|----------|
| [Pint](https://laravel.com/docs/pint) | `composer lint` / `composer format` | Laravel preset + strict types |
| [PHPStan](https://phpstan.org) (Larastan) | `composer analyse` | Level 8 |
| [PHPUnit](https://phpunit.de) | `composer test` | — |

`composer check` runs all three.

## Roadmap

Phase 3 — order lifecycle webhooks, OAuth 2.0 identity linking, and AP2 agent-authorized
payments — is mapped out in [docs/roadmap.md](docs/roadmap.md).

## Documentation

| Guide | Contents |
|-------|----------|
| [Installation](docs/installation.md) | Composer setup, publishing, what gets registered |
| [Configuration](docs/configuration.md) | Every `config/ucp.php` key |
| [Catalog provider](docs/catalog-provider.md) | The catalog contract, the DTOs, money precision |
| [Cart & checkout providers](docs/checkout-provider.md) | The session contracts, lifecycle, discounts, fulfilment, payment |
| [Multi-tenancy](docs/multi-tenancy.md) | Per-tenant manifests and capabilities |
| [Manifest reference](docs/manifest-reference.md) | The `/.well-known/ucp` JSON structure |
| [Roadmap](docs/roadmap.md) | Phase 3 |

## Contributing

Bug reports and pull requests are welcome. Please run `composer check` before opening a
PR. See [CHANGELOG.md](CHANGELOG.md) for release history.

## License

The MIT License. See [LICENSE](LICENSE).

## Credits

- Built by [Tolga Can Günel](https://github.com/tcgunel).
- Implements the [Universal Commerce Protocol](https://ucp.dev) — a project of Google
  and the broader commerce community.
