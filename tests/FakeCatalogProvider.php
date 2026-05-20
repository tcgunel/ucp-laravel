<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\Tests;

use Tcgunel\Ucp\Contracts\CatalogProvider;
use Tcgunel\Ucp\DTO\Availability;
use Tcgunel\Ucp\DTO\Money;
use Tcgunel\Ucp\DTO\PriceRange;
use Tcgunel\Ucp\DTO\Product;
use Tcgunel\Ucp\DTO\RequestContext;
use Tcgunel\Ucp\DTO\SearchQuery;
use Tcgunel\Ucp\DTO\SearchResult;
use Tcgunel\Ucp\DTO\SelectedOption;
use Tcgunel\Ucp\DTO\Variant;

/**
 * An in-memory catalog provider with a single fixture product, used to
 * exercise the catalog endpoints without a database.
 */
final class FakeCatalogProvider implements CatalogProvider
{
    public function search(SearchQuery $query): SearchResult
    {
        return new SearchResult(
            products: [$this->ring()],
            cursor: 'next-page',
            hasNextPage: true,
        );
    }

    public function lookup(array $ids, RequestContext $context): array
    {
        return in_array('ring-001', $ids, true) ? [$this->ring()] : [];
    }

    public function product(string $id, array $selected, array $preferences, RequestContext $context): ?Product
    {
        return $id === 'ring-001' ? $this->ring() : null;
    }

    private function ring(): Product
    {
        // 1.499,00 TRY expressed in minor units (kuruş).
        $price = new Money(149_900, 'TRY');

        return new Product(
            id: 'ring-001',
            title: 'Altın Alyans 22 Ayar',
            description: '22 ayar Cumhuriyet altını alyans.',
            priceRange: PriceRange::uniform($price),
            variants: [
                new Variant(
                    id: 'ring-001-54',
                    title: '54 mm',
                    price: $price,
                    availability: Availability::inStock(7),
                    sku: 'ALY-22-54',
                    options: [new SelectedOption('Beden', '54 mm')],
                ),
            ],
            handle: 'altin-alyans-22-ayar',
        );
    }
}
