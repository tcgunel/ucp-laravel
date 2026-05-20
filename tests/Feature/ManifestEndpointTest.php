<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\Tests\Feature;

use Illuminate\Foundation\Application;
use Tcgunel\Ucp\Tests\FakeCatalogProvider;
use Tcgunel\Ucp\Tests\TestCase;
use Tcgunel\Ucp\Ucp;

final class ManifestEndpointTest extends TestCase
{
    public function test_it_serves_the_discovery_manifest(): void
    {
        $response = $this->getJson('/.well-known/ucp');

        $response
            ->assertOk()
            ->assertJsonPath('ucp.version', '2026-04-08')
            ->assertJsonStructure([
                'ucp' => ['version', 'services', 'capabilities'],
                'signing_keys',
            ]);

        $manifest = $response->json();

        $this->assertArrayHasKey('dev.ucp.shopping', $manifest['ucp']['services']);
        $this->assertArrayHasKey('dev.ucp.shopping.catalog', $manifest['ucp']['capabilities']);
        $this->assertSame('rest', $manifest['ucp']['services']['dev.ucp.shopping'][0]['transport']);
    }

    public function test_the_manifest_is_publicly_cacheable(): void
    {
        $response = $this->getJson('/.well-known/ucp');

        $cacheControl = (string) $response->headers->get('Cache-Control');

        $this->assertStringContainsString('public', $cacheControl);
        $this->assertStringContainsString('max-age=', $cacheControl);
    }

    public function test_the_advertised_endpoint_follows_the_request_host(): void
    {
        $response = $this->getJson('http://tenant-a.test/.well-known/ucp');

        $manifest = $response->assertOk()->json();

        $this->assertSame(
            'http://tenant-a.test',
            $manifest['ucp']['services']['dev.ucp.shopping'][0]['endpoint'],
        );
    }

    public function test_the_manifest_can_be_customized_per_request(): void
    {
        Ucp::resolveManifestUsing(static function (array $manifest): array {
            $manifest['organization'] = ['name' => 'Kuyumcu A'];

            return $manifest;
        });

        $this->getJson('/.well-known/ucp')
            ->assertOk()
            ->assertJsonPath('organization.name', 'Kuyumcu A');
    }

    public function test_a_capability_is_advertised_only_when_its_provider_is_configured(): void
    {
        $capabilities = $this->getJson('/.well-known/ucp')->json('ucp.capabilities');

        // The catalog provider is configured (see defineEnvironment).
        $this->assertArrayHasKey('dev.ucp.shopping.catalog', $capabilities);

        // The cart and checkout providers are still their Null defaults.
        $this->assertArrayNotHasKey('dev.ucp.shopping.cart', $capabilities);
        $this->assertArrayNotHasKey('dev.ucp.shopping.checkout', $capabilities);
    }

    /**
     * @param  Application  $app
     */
    protected function defineEnvironment($app): void
    {
        // A configured provider makes the catalog capability advertisable.
        $app['config']->set('ucp.catalog_provider', FakeCatalogProvider::class);
    }
}
