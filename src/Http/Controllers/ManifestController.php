<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\Http\Controllers;

use Illuminate\Contracts\Config\Repository as Config;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Tcgunel\Ucp\Manifest\ManifestBuilder;

/**
 * Serves the UCP discovery manifest at /.well-known/ucp.
 *
 * The response is public, unauthenticated and cacheable so that agent
 * crawlers can fetch it without credentials.
 */
final class ManifestController
{
    public function __invoke(Request $request, ManifestBuilder $builder, Config $config): JsonResponse
    {
        $configured = $config->get('ucp.manifest.cache_max_age', 3600);
        $maxAge = is_int($configured) ? max($configured, 60) : 3600;

        return response()
            ->json($builder->build($request), 200, [], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
            ->header('Cache-Control', "public, max-age={$maxAge}");
    }
}
