<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\DTO;

use Tcgunel\Ucp\Support\Arr;

/**
 * OAuth 2.0 authorization server metadata (RFC 8414), served at
 * `/.well-known/oauth-authorization-server` for UCP Identity Linking.
 *
 * The endpoint URLs point at your application's OAuth server (e.g. Laravel
 * Passport) — this package serves only the discovery document.
 */
final readonly class AuthorizationServerMetadata
{
    /**
     * @param  list<string>  $scopesSupported
     * @param  list<string>  $responseTypesSupported
     * @param  list<string>  $grantTypesSupported
     * @param  list<string>  $codeChallengeMethodsSupported
     */
    public function __construct(
        public string $issuer,
        public string $authorizationEndpoint,
        public string $tokenEndpoint,
        public ?string $revocationEndpoint = null,
        public ?string $jwksUri = null,
        public array $scopesSupported = [],
        public array $responseTypesSupported = ['code'],
        public array $grantTypesSupported = ['authorization_code', 'refresh_token'],
        public array $codeChallengeMethodsSupported = ['S256'],
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return Arr::pruneNull([
            'issuer' => $this->issuer,
            'authorization_endpoint' => $this->authorizationEndpoint,
            'token_endpoint' => $this->tokenEndpoint,
            'revocation_endpoint' => $this->revocationEndpoint,
            'jwks_uri' => $this->jwksUri,
            'scopes_supported' => $this->scopesSupported,
            'response_types_supported' => $this->responseTypesSupported,
            'grant_types_supported' => $this->grantTypesSupported,
            'code_challenge_methods_supported' => $this->codeChallengeMethodsSupported,
        ]);
    }
}
