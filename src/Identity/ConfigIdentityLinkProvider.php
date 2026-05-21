<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\Identity;

use Illuminate\Contracts\Config\Repository as Config;
use Illuminate\Http\Request;
use Tcgunel\Ucp\Contracts\IdentityLinkProvider;
use Tcgunel\Ucp\DTO\AuthorizationServerMetadata;
use Tcgunel\Ucp\DTO\ProtectedResourceMetadata;

/**
 * The default identity-linking provider: it builds the OAuth discovery
 * documents from the `ucp.identity` config block. Identity linking is
 * considered unconfigured — and the capability is not advertised — until
 * `ucp.identity.issuer` is set.
 */
final class ConfigIdentityLinkProvider implements IdentityLinkProvider
{
    public function __construct(private readonly Config $config) {}

    public function authorizationServer(Request $request): ?AuthorizationServerMetadata
    {
        $issuer = $this->string('issuer');
        $authorizationEndpoint = $this->string('authorization_endpoint');
        $tokenEndpoint = $this->string('token_endpoint');

        if ($issuer === null || $authorizationEndpoint === null || $tokenEndpoint === null) {
            return null;
        }

        return new AuthorizationServerMetadata(
            issuer: $issuer,
            authorizationEndpoint: $authorizationEndpoint,
            tokenEndpoint: $tokenEndpoint,
            revocationEndpoint: $this->string('revocation_endpoint'),
            jwksUri: $this->string('jwks_uri'),
            scopesSupported: $this->scopes(),
        );
    }

    public function protectedResource(Request $request): ?ProtectedResourceMetadata
    {
        $issuer = $this->string('issuer');

        if ($issuer === null) {
            return null;
        }

        return new ProtectedResourceMetadata(
            resource: rtrim($request->getSchemeAndHttpHost(), '/'),
            authorizationServers: [$issuer],
            scopesSupported: $this->scopes(),
        );
    }

    private function string(string $key): ?string
    {
        $value = $this->config->get("ucp.identity.{$key}");

        return is_string($value) && $value !== '' ? $value : null;
    }

    /**
     * @return list<string>
     */
    private function scopes(): array
    {
        $scopes = $this->config->get('ucp.identity.scopes_supported', []);

        if (! is_array($scopes)) {
            return [];
        }

        $result = [];

        foreach ($scopes as $scope) {
            if (is_string($scope)) {
                $result[] = $scope;
            }
        }

        return $result;
    }
}
