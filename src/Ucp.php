<?php

declare(strict_types=1);

namespace Tcgunel\Ucp;

use Closure;
use Illuminate\Http\Request;

/**
 * Entry point for runtime customization of UCP behaviour.
 *
 * The most common use is per-tenant manifest resolution: register a callback
 * that receives the built manifest array and the current request, and returns
 * a modified manifest. This is how multi-tenant applications expose a distinct
 * profile per tenant domain. See docs/multi-tenancy.md.
 */
final class Ucp
{
    /** @var (Closure(array<string,mixed>, Request): array<string,mixed>)|null */
    private static ?Closure $manifestResolver = null;

    /**
     * Register a callback that may rewrite the discovery manifest per request.
     *
     * @param  (Closure(array<string,mixed>, Request): array<string,mixed>)|null  $resolver
     */
    public static function resolveManifestUsing(?Closure $resolver): void
    {
        self::$manifestResolver = $resolver;
    }

    /**
     * The registered manifest resolver, if any.
     *
     * @internal Consumed by ManifestBuilder.
     *
     * @return (Closure(array<string,mixed>, Request): array<string,mixed>)|null
     */
    public static function manifestResolver(): ?Closure
    {
        return self::$manifestResolver;
    }

    /**
     * Forget any registered customizations. Primarily useful between tests.
     */
    public static function flush(): void
    {
        self::$manifestResolver = null;
    }
}
