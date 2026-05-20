<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Tcgunel\Ucp\DTO\RequestContext;

/**
 * Shared base for UCP catalog request objects. Provides typed input
 * accessors and the "context" block parser.
 *
 * Catalog endpoints are public, so authorize() returns true — restrict
 * access with route middleware (config: ucp.route.middleware) instead.
 */
abstract class UcpFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function stringOrNull(string $key): ?string
    {
        $value = $this->input($key);

        return is_string($value) && $value !== '' ? $value : null;
    }

    protected function intOrNull(string $key): ?int
    {
        $value = $this->input($key);

        if (is_int($value)) {
            return $value;
        }

        return is_numeric($value) ? (int) $value : null;
    }

    /**
     * Non-empty strings from an array-valued input, re-indexed as a list.
     *
     * @return list<string>
     */
    protected function stringList(string $key): array
    {
        $value = $this->input($key);

        if (! is_array($value)) {
            return [];
        }

        $result = [];

        foreach ($value as $item) {
            if (is_string($item) && $item !== '') {
                $result[] = $item;
            }
        }

        return $result;
    }

    protected function requestContext(): RequestContext
    {
        return new RequestContext(
            addressCountry: $this->stringOrNull('context.address_country'),
            addressRegion: $this->stringOrNull('context.address_region'),
            language: $this->stringOrNull('context.language'),
        );
    }
}
