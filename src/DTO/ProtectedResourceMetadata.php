<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\DTO;

/**
 * OAuth 2.0 protected resource metadata (RFC 9728), served at
 * `/.well-known/oauth-protected-resource` for UCP Identity Linking. It tells
 * agents which authorization server protects this storefront's UCP API.
 */
final readonly class ProtectedResourceMetadata
{
    /**
     * @param  list<string>  $authorizationServers
     * @param  list<string>  $scopesSupported
     * @param  list<string>  $bearerMethodsSupported
     */
    public function __construct(
        public string $resource,
        public array $authorizationServers = [],
        public array $scopesSupported = [],
        public array $bearerMethodsSupported = ['header'],
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'resource' => $this->resource,
            'authorization_servers' => $this->authorizationServers,
            'scopes_supported' => $this->scopesSupported,
            'bearer_methods_supported' => $this->bearerMethodsSupported,
        ];
    }
}
