<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\DTO;

/**
 * A normalized catalog search request handed to a CatalogProvider. Price
 * bounds are expressed in currency minor units, matching {@see Money}.
 */
final readonly class SearchQuery
{
    /**
     * @param  list<string>  $categories
     */
    public function __construct(
        public ?string $query = null,
        public array $categories = [],
        public ?int $priceMin = null,
        public ?int $priceMax = null,
        public Pagination $pagination = new Pagination,
        public RequestContext $context = new RequestContext,
    ) {}

    public function hasQuery(): bool
    {
        return $this->query !== null && $this->query !== '';
    }
}
