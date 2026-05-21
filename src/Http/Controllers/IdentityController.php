<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Tcgunel\Ucp\Contracts\IdentityLinkProvider;
use Tcgunel\Ucp\DTO\AuthorizationServerMetadata;
use Tcgunel\Ucp\DTO\ProtectedResourceMetadata;

/**
 * Serves the UCP Identity Linking OAuth 2.0 discovery documents — the
 * authorization-server metadata (RFC 8414) and the protected-resource
 * metadata (RFC 9728).
 *
 * The actual /oauth2/* endpoints belong to the host application's OAuth
 * server; this controller only publishes where to find them.
 */
final class IdentityController
{
    public function __construct(private readonly IdentityLinkProvider $identity) {}

    public function authorizationServer(Request $request): JsonResponse
    {
        $metadata = $this->identity->authorizationServer($request);

        if (! $metadata instanceof AuthorizationServerMetadata) {
            return $this->notConfigured();
        }

        return $this->json($metadata->toArray());
    }

    public function protectedResource(Request $request): JsonResponse
    {
        $metadata = $this->identity->protectedResource($request);

        if (! $metadata instanceof ProtectedResourceMetadata) {
            return $this->notConfigured();
        }

        return $this->json($metadata->toArray());
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function json(array $payload): JsonResponse
    {
        return response()
            ->json($payload, 200, [], JSON_UNESCAPED_SLASHES)
            ->header('Cache-Control', 'public, max-age=3600');
    }

    private function notConfigured(): JsonResponse
    {
        return response()->json(['error' => 'identity_linking_not_configured'], 404);
    }
}
