<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\Tests\Feature;

use Illuminate\Foundation\Application;
use Tcgunel\Ucp\Tests\TestCase;

final class IdentityEndpointTest extends TestCase
{
    public function test_authorization_server_metadata_is_served(): void
    {
        $this->getJson('/.well-known/oauth-authorization-server')
            ->assertOk()
            ->assertJsonPath('issuer', 'https://store.example.com')
            ->assertJsonPath('token_endpoint', 'https://store.example.com/oauth2/token')
            ->assertJsonPath('code_challenge_methods_supported.0', 'S256');
    }

    public function test_protected_resource_metadata_is_served(): void
    {
        $this->getJson('http://store.example.com/.well-known/oauth-protected-resource')
            ->assertOk()
            ->assertJsonPath('resource', 'http://store.example.com')
            ->assertJsonPath('authorization_servers.0', 'https://store.example.com');
    }

    public function test_identity_linking_capability_is_advertised_when_configured(): void
    {
        $capabilities = $this->getJson('/.well-known/ucp')->json('ucp.capabilities');

        $this->assertArrayHasKey('dev.ucp.common.identity_linking', $capabilities);
    }

    public function test_discovery_returns_404_when_identity_is_not_configured(): void
    {
        config()->set('ucp.identity.issuer', null);

        $this->getJson('/.well-known/oauth-authorization-server')->assertNotFound();
        $this->getJson('/.well-known/oauth-protected-resource')->assertNotFound();
    }

    /**
     * @param  Application  $app
     */
    protected function defineEnvironment($app): void
    {
        $app['config']->set('ucp.identity', [
            'issuer' => 'https://store.example.com',
            'authorization_endpoint' => 'https://store.example.com/oauth2/authorize',
            'token_endpoint' => 'https://store.example.com/oauth2/token',
            'revocation_endpoint' => 'https://store.example.com/oauth2/revoke',
            'jwks_uri' => 'https://store.example.com/oauth2/jwks',
            'scopes_supported' => ['dev.ucp.shopping.order:read'],
        ]);
    }
}
