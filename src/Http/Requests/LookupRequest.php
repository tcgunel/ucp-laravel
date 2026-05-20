<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\Http\Requests;

use Tcgunel\Ucp\DTO\RequestContext;

/**
 * Validates `POST /catalog/lookup` — fetch products by id.
 */
final class LookupRequest extends UcpFormRequest
{
    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'ids' => ['required', 'array', 'min:1', 'max:100'],
            'ids.*' => ['string'],
            'context' => ['nullable', 'array'],
            'context.address_country' => ['nullable', 'string', 'size:2'],
            'context.address_region' => ['nullable', 'string', 'max:64'],
            'context.language' => ['nullable', 'string', 'max:16'],
        ];
    }

    /**
     * @return list<string>
     */
    public function ids(): array
    {
        return $this->stringList('ids');
    }

    public function context(): RequestContext
    {
        return $this->requestContext();
    }
}
