<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\DTO;

/**
 * The outcome of a catalog search: the matched products plus an opaque
 * cursor for fetching the next page, if any.
 */
final readonly class SearchResult
{
    /**
     * @param  list<Product>  $products
     */
    public function __construct(
        public array $products = [],
        public ?string $cursor = null,
        public bool $hasNextPage = false,
    ) {}

    /**
     * An empty result set.
     */
    public static function empty(): self
    {
        return new self;
    }
}
