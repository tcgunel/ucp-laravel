<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\Catalog;

use Tcgunel\Ucp\Contracts\CatalogProvider;
use Tcgunel\Ucp\DTO\Product;
use Tcgunel\Ucp\DTO\RequestContext;
use Tcgunel\Ucp\DTO\SearchQuery;
use Tcgunel\Ucp\DTO\SearchResult;
use Tcgunel\Ucp\DTO\SelectedOption;

/**
 * A catalog provider that returns no products.
 *
 * Bound by default so the package is safe to install before a real provider
 * is configured: the UCP endpoints stay reachable and respond with valid,
 * empty result sets. Replace it via the `ucp.catalog_provider` config key.
 */
final class NullCatalogProvider implements CatalogProvider
{
    public function search(SearchQuery $query): SearchResult
    {
        return SearchResult::empty();
    }

    /**
     * @param  list<string>  $ids
     * @return list<Product>
     */
    public function lookup(array $ids, RequestContext $context): array
    {
        return [];
    }

    /**
     * @param  list<SelectedOption>  $selected
     * @param  list<string>  $preferences
     */
    public function product(string $id, array $selected, array $preferences, RequestContext $context): ?Product
    {
        return null;
    }
}
