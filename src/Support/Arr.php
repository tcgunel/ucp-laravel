<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\Support;

/**
 * Internal array helpers for assembling UCP response payloads.
 */
final class Arr
{
    private function __construct()
    {
        // Static helper — not instantiable.
    }

    /**
     * Drop entries with a null value. UCP omits absent optional fields
     * rather than serialising them as `null`.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public static function pruneNull(array $data): array
    {
        return array_filter($data, static fn (mixed $value): bool => $value !== null);
    }
}
