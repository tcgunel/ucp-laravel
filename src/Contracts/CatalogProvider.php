<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\Contracts;

use Tcgunel\Ucp\DTO\Product;
use Tcgunel\Ucp\DTO\RequestContext;
use Tcgunel\Ucp\DTO\SearchQuery;
use Tcgunel\Ucp\DTO\SearchResult;
use Tcgunel\Ucp\DTO\SelectedOption;

/**
 * The single integration surface a host application implements to expose its
 * products to UCP shopping agents.
 *
 * Implementations are resolved from the service container, so they may
 * type-hint their own dependencies — repositories, the current tenant, a
 * search client, and so on. See docs/catalog-provider.md.
 */
interface CatalogProvider
{
    /**
     * Search the catalog by free-text query and/or structured filters.
     *
     * Backs `POST /catalog/search` (dev.ucp.shopping.catalog.search).
     */
    public function search(SearchQuery $query): SearchResult;

    /**
     * Resolve a set of products by their UCP product ids.
     *
     * Unknown ids MUST be omitted from the result rather than raising an
     * error — partial success is expected behaviour.
     *
     * Backs `POST /catalog/lookup` (dev.ucp.shopping.catalog.lookup).
     *
     * @param  list<string>  $ids
     * @return list<Product>
     */
    public function lookup(array $ids, RequestContext $context): array;

    /**
     * Resolve a single product for the detail view, optionally narrowed by
     * option values the shopper has already selected.
     *
     * Backs `POST /catalog/product`.
     *
     * @param  list<SelectedOption>  $selected  Option values already chosen.
     * @param  list<string>  $preferences  Option axes, in the order the agent
     *                                     wants the shopper to resolve them.
     * @return Product|null Null when no product matches the id.
     */
    public function product(string $id, array $selected, array $preferences, RequestContext $context): ?Product;
}
