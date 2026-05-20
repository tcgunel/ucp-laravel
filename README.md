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

`ucp-laravel` makes your application **UCP-discoverable**. You implement a single
contract that maps your products onto the UCP catalog schema; the package serves the
discovery manifest, the catalog endpoints, validation, and the response envelopes.

---

## Scope — Phase 1: Discovery

UCP spans the whole purchase journey. This package is delivered in phases; **v0.x ships
Phase 1 — Discovery**:

| Capability | UCP identifier | Status |
|------------|----------------|--------|
| Discovery manifest | `/.well-known/ucp` | ✅ Shipped |
| Catalog — search / lookup / detail | `dev.ucp.shopping.catalog` | ✅ Shipped |
| Cart | `dev.ucp.shopping.cart` | 🗺️ [Roadmap](docs/roadmap.md) |
| Checkout | `dev.ucp.shopping.checkout` | 🗺️ [Roadmap](docs/roadmap.md) |
| Order webhooks | `dev.ucp.shopping.order` | 🗺️ [Roadmap](docs/roadmap.md) |
| Payments (AP2) | `dev.ucp.shopping.ap2_mandate` | 🗺️ [Roadmap](docs/roadmap.md) |

Phase 1 is **read-only and unauthenticated** — there is no payment surface, so it is
safe to ship today. It targets UCP specification version **`2026-04-08`**.

> **Spec note.** UCP is young and its schemas are still moving. This package mirrors the
> `2026-04-08` revision; treat the JSON shapes as a faithful implementation, not a frozen
> guarantee. See [docs/manifest-reference.md](docs/manifest-reference.md) and verify
> against [ucp.dev](https://ucp.dev) before going to production.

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
repository in the host app's `composer.json` — see
[docs/installation.md](docs/installation.md).

Publish the config file (optional — the package works with sensible defaults):

```bash
php artisan vendor:publish --tag=ucp-config
```

The service provider is auto-discovered. Out of the box the UCP endpoints are live and
respond with empty result sets until you supply a catalog provider.

## Quick start

### 1. Implement the catalog provider

`CatalogProvider` is the **single integration surface**. It is resolved from the
container, so it may type-hint your repositories, the current tenant, a search client —
whatever you need.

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
            ->when($query->categories !== [], fn ($q) => $q->whereIn('category', $query->categories))
            ->limit($query->pagination->limit)
            ->get();

        return new SearchResult(
            products: $listings->map($this->toUcpProduct(...))->all(),
        );
    }

    public function lookup(array $ids, RequestContext $context): array
    {
        return Listing::query()->findMany($ids)
            ->map($this->toUcpProduct(...))
            ->all();
    }

    public function product(string $id, array $selected, array $preferences, RequestContext $context): ?Product
    {
        $listing = Listing::query()->find($id);

        return $listing instanceof Listing ? $this->toUcpProduct($listing) : null;
    }

    private function toUcpProduct(Listing $listing): Product
    {
        // UCP money is an integer in the currency's minor units (kuruş for TRY).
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
            url: route('shop.product', $listing),
        );
    }
}
```

### 2. Register it

In `config/ucp.php`:

```php
'catalog_provider' => \App\Ucp\EloquentCatalogProvider::class,
```

That is the whole integration. Your store is now UCP-discoverable.

## Endpoints

| Method & path | Capability | Purpose |
|---------------|------------|---------|
| `GET /.well-known/ucp` | discovery | The capability manifest agents fetch first |
| `POST /catalog/search` | `…catalog.search` | Free-text + filtered product search |
| `POST /catalog/lookup` | `…catalog.lookup` | Resolve products by id |
| `POST /catalog/product` | `…catalog` | Full product detail with variant narrowing |

### Example

```http
POST /catalog/search
Content-Type: application/json

{ "query": "altın alyans", "pagination": { "limit": 20 } }
```

```json
{
  "ucp": {
    "version": "2026-04-08",
    "capabilities": { "dev.ucp.shopping.catalog.search": [{ "version": "2026-04-08" }] }
  },
  "products": [
    {
      "id": "ring-001",
      "title": "Altın Alyans 22 Ayar",
      "description": "22 ayar Cumhuriyet altını alyans.",
      "price_range": {
        "min": { "amount": 149900, "currency": "TRY" },
        "max": { "amount": 149900, "currency": "TRY" }
      },
      "variants": [
        {
          "id": "ring-001-54",
          "title": "54 mm",
          "price": { "amount": 149900, "currency": "TRY" },
          "availability": { "state": "in_stock", "quantity": 7 },
          "sku": "ALY-22-54"
        }
      ]
    }
  ],
  "pagination": { "cursor": null, "has_next_page": false }
}
```

## How it works

```
   AI shopping agent
          │
          ├── GET /.well-known/ucp ──► ManifestController ──► ManifestBuilder
          │                                                   (config + per-request resolver)
          │
          └── POST /catalog/* ───────► CatalogController ───► CatalogProvider  ← YOUR CODE
                                       (validate → DTO)        (your DB / search engine)
```

The package owns the protocol — routing, the manifest, request validation, the `ucp`
response envelope, the catalog JSON schema. Your application owns the data, through one
contract. Controllers stay thin; DTOs are immutable; the provider is an interface — so a
second product source (a different model, a search service) is a drop-in replacement.

## Configuration

`config/ucp.php` covers the spec version, the catalog provider, route prefix / domain /
middleware, manifest caching, advertised capabilities and signing keys. Every key is
documented inline and in [docs/configuration.md](docs/configuration.md).

## Multi-tenancy

The package is built for multi-tenant SaaS. Endpoint URLs in the manifest follow the
**request host**, so per-tenant domains work with zero extra wiring. For a distinct
catalog and manifest per tenant, see [docs/multi-tenancy.md](docs/multi-tenancy.md) —
it covers tenant-scoped route registration and the `Ucp::resolveManifestUsing()` hook.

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

Phase 2 (checkout) and Phase 3 (orders + AP2 payments) are mapped out in
[docs/roadmap.md](docs/roadmap.md), including the iframe checkout fallback for payment
service providers that do not yet speak AP2.

## Documentation

| Guide | Contents |
|-------|----------|
| [Installation](docs/installation.md) | Composer setup, publishing, what gets registered |
| [Configuration](docs/configuration.md) | Every `config/ucp.php` key |
| [Catalog provider](docs/catalog-provider.md) | The contract, the DTOs, money precision |
| [Multi-tenancy](docs/multi-tenancy.md) | Per-tenant manifests and catalogs |
| [Manifest reference](docs/manifest-reference.md) | The `/.well-known/ucp` JSON structure |
| [Roadmap](docs/roadmap.md) | Phases 2 and 3 |

## Contributing

Bug reports and pull requests are welcome. Please run `composer check` before opening a
PR. See [CHANGELOG.md](CHANGELOG.md) for release history.

## License

The MIT License. See [LICENSE](LICENSE).

## Credits

- Built by [Tolga Can Günel](https://github.com/tcgunel).
- Implements the [Universal Commerce Protocol](https://ucp.dev) — a project of Google
  and the broader commerce community.
