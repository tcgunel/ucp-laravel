<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\Contracts;

use Illuminate\Http\Request;
use Tcgunel\Ucp\DTO\AuthorizationServerMetadata;
use Tcgunel\Ucp\DTO\ProtectedResourceMetadata;
use Tcgunel\Ucp\Identity\ConfigIdentityLinkProvider;

/**
 * The contract a host application implements to back UCP Identity Linking
 * (dev.ucp.common.identity_linking).
 *
 * The package serves only the OAuth 2.0 discovery documents — the actual
 * authorization server (the /oauth2/* endpoints) is your application's, e.g.
 * Laravel Passport. This contract supplies the metadata that points agents at
 * it. The config-backed {@see ConfigIdentityLinkProvider}
 * is the default implementation.
 *
 * A method returns null when identity linking is not configured; the
 * discovery endpoint then answers 404.
 */
interface IdentityLinkProvider
{
    /**
     * Metadata for `/.well-known/oauth-authorization-server` (RFC 8414).
     */
    public function authorizationServer(Request $request): ?AuthorizationServerMetadata;

    /**
     * Metadata for `/.well-known/oauth-protected-resource` (RFC 9728).
     */
    public function protectedResource(Request $request): ?ProtectedResourceMetadata;
}
