<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\DTO;

/**
 * Pagination input for a catalog search request. UCP uses opaque cursors;
 * the meaning of a cursor is defined entirely by the CatalogProvider that
 * issued it.
 */
final readonly class Pagination
{
    public function __construct(
        public int $limit = 20,
        public ?string $cursor = null,
    ) {}
}
