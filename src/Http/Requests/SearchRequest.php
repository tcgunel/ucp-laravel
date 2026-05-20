<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\Http\Requests;

use Tcgunel\Ucp\DTO\Pagination;
use Tcgunel\Ucp\DTO\SearchQuery;

/**
 * Validates `POST /catalog/search` and maps it onto a {@see SearchQuery}.
 */
final class SearchRequest extends UcpFormRequest
{
    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'query' => ['nullable', 'string', 'max:512'],
            'filters' => ['nullable', 'array'],
            'filters.categories' => ['nullable', 'array'],
            'filters.categories.*' => ['string'],
            'filters.price' => ['nullable', 'array'],
            'filters.price.min' => ['nullable', 'integer', 'min:0'],
            'filters.price.max' => ['nullable', 'integer', 'min:0'],
            'pagination' => ['nullable', 'array'],
            'pagination.limit' => ['nullable', 'integer', 'min:1', 'max:100'],
            'pagination.cursor' => ['nullable', 'string'],
            'context' => ['nullable', 'array'],
            'context.address_country' => ['nullable', 'string', 'size:2'],
            'context.address_region' => ['nullable', 'string', 'max:64'],
            'context.language' => ['nullable', 'string', 'max:16'],
        ];
    }

    public function toQuery(): SearchQuery
    {
        return new SearchQuery(
            query: $this->stringOrNull('query'),
            categories: $this->stringList('filters.categories'),
            priceMin: $this->intOrNull('filters.price.min'),
            priceMax: $this->intOrNull('filters.price.max'),
            pagination: new Pagination(
                limit: $this->intOrNull('pagination.limit') ?? 20,
                cursor: $this->stringOrNull('pagination.cursor'),
            ),
            context: $this->requestContext(),
        );
    }
}
