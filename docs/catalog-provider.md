# The catalog provider

`CatalogProvider` is the single contract you implement to expose your products to UCP
shopping agents. The package handles routing, validation, the manifest and the response
envelope; your provider supplies the data.

## The contract

```php
namespace Tcgunel\Ucp\Contracts;

interface CatalogProvider
{
    public function search(SearchQuery $query): SearchResult;

    /** @param list<string> $ids @return list<Product> */
    public function lookup(array $ids, RequestContext $context): array;

    /** @param list<SelectedOption> $selected @param list<string> $preferences */
    public function product(string $id, array $selected, array $preferences, RequestContext $context): ?Product;
}
```

| Method | Endpoint | Notes |
|--------|----------|-------|
| `search` | `POST /catalog/search` | Free-text + filtered search. |
| `lookup` | `POST /catalog/lookup` | Resolve products by id. **Omit unknown ids** — partial success is expected. |
| `product` | `POST /catalog/product` | Single product detail. Return `null` for an unknown id; the controller answers `404`. |

Providers are resolved from the service container, so the constructor may type-hint any
dependency — repositories, a search client, the current tenant.

## Registering

```php
// config/ucp.php
'catalog_provider' => \App\Ucp\EloquentCatalogProvider::class,
```

## Data transfer objects

All DTOs live in `Tcgunel\Ucp\DTO` and are immutable (`readonly`). Build them with named
arguments.

| DTO | Key fields |
|-----|------------|
| `Product` | `id`, `title`, `description`, `priceRange`, `variants` (required); `handle`, `url`, `categories`, `media`, `options`, `rating`, `tags`, `metadata` |
| `Variant` | `id`, `title`, `price`, `availability` (required); `sku`, `listPrice`, `options`, `media`, `url`, `description` |
| `Money` | `amount` (int, minor units), `currency` (ISO 4217) |
| `PriceRange` | `min`, `max` — or `PriceRange::uniform($money)` |
| `Availability` | `Availability::inStock($qty)`, `Availability::outOfStock()` |
| `Media` | `Media::image($url, $alt)`, `Media::video($url, $alt)` |
| `ProductOption` | `name`, `values[]` — a product-level option axis |
| `SelectedOption` | `name`, `label` — a resolved variant selection |
| `SearchResult` | `products[]`, `cursor`, `hasNextPage` |

## Money precision

UCP money is an **integer in the currency's minor units** — 2 decimal places, i.e.
*kuruş* for TRY, cents for USD. `1.499,00 ₺` is `149900`.

```php
new Money(149900, 'TRY'); // 1.499,00 ₺
```

If your application stores money at a different precision, convert inside the provider.
A store that keeps integer money at **4-decimal precision** (value × 10 000) divides by
100 to reach UCP minor units:

```php
// $listing->price is an integer at 4-decimal precision (e.g. 14_990_000)
$ucpAmount = intdiv($listing->price, 100); // → 149900
$price = new Money($ucpAmount, 'TRY');
```

Pick one convention and apply it consistently across `search`, `lookup` and `product`.

## Worked example

```php
namespace App\Ucp;

use App\Models\Product as Listing;
use Tcgunel\Ucp\Contracts\CatalogProvider;
use Tcgunel\Ucp\DTO\Availability;
use Tcgunel\Ucp\DTO\Media;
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
            ->with('media')
            ->when($query->hasQuery(), fn ($q) => $q->whereFullText('name', $query->query))
            ->when($query->categories !== [], fn ($q) => $q->whereIn('category', $query->categories))
            ->when($query->priceMin !== null, fn ($q) => $q->where('price', '>=', $query->priceMin))
            ->when($query->priceMax !== null, fn ($q) => $q->where('price', '<=', $query->priceMax))
            ->limit($query->pagination->limit)
            ->get();

        return new SearchResult(
            products: $listings->map($this->toUcpProduct(...))->all(),
        );
    }

    public function lookup(array $ids, RequestContext $context): array
    {
        return Listing::query()->with('media')->findMany($ids)
            ->map($this->toUcpProduct(...))
            ->all();
    }

    public function product(string $id, array $selected, array $preferences, RequestContext $context): ?Product
    {
        $listing = Listing::query()->with('media')->find($id);

        return $listing instanceof Listing ? $this->toUcpProduct($listing) : null;
    }

    private function toUcpProduct(Listing $listing): Product
    {
        $price = new Money(intdiv((int) $listing->price, 100), 'TRY');

        return new Product(
            id: (string) $listing->id,
            title: $listing->name,
            description: strip_tags((string) $listing->description),
            priceRange: PriceRange::uniform($price),
            variants: [
                new Variant(
                    id: (string) $listing->id,
                    title: $listing->name,
                    price: $price,
                    availability: $listing->stock > 0
                        ? Availability::inStock((int) $listing->stock)
                        : Availability::outOfStock(),
                    sku: $listing->sku,
                ),
            ],
            handle: $listing->slug,
            url: route('shop.product', $listing),
            media: $listing->media
                ->map(fn ($m) => Media::image($m->url, $listing->name))
                ->all(),
        );
    }
}
```

## Tips

- **Eager-load** relations (`media`, `variants`) to avoid N+1 queries — agents fetch
  many products per request.
- **Pagination** is cursor-based. Encode whatever you need (offset, last id, a search
  engine token) into the `SearchResult` `cursor`; you receive it back on
  `SearchQuery::$pagination->cursor`.
- A product **must carry at least one variant** — the variant `id` is what a future
  checkout capability will reference as the line item.
- Provider methods are plain PHP. Unit-test them by constructing a `SearchQuery` and
  asserting on the returned DTOs — no HTTP needed.
