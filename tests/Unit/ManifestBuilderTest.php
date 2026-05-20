<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\Tests\Unit;

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Tcgunel\Ucp\Manifest\ManifestBuilder;
use Tcgunel\Ucp\Tests\FakeCatalogProvider;
use Tcgunel\Ucp\Tests\TestCase;

final class ManifestBuilderTest extends TestCase
{
    public function test_it_builds_a_spec_shaped_manifest(): void
    {
        $manifest = $this->builder()->build(Request::create('https://store.example.com/.well-known/ucp'));

        $this->assertSame('2026-04-08', $manifest['ucp']['version']);
        $this->assertArrayHasKey('services', $manifest['ucp']);
        $this->assertArrayHasKey('capabilities', $manifest['ucp']);
        $this->assertArrayHasKey('signing_keys', $manifest);
        $this->assertArrayHasKey('dev.ucp.shopping.catalog', $manifest['ucp']['capabilities']);
    }

    public function test_the_service_endpoint_reflects_the_request_host(): void
    {
        $manifest = $this->builder()->build(Request::create('https://tenant-a.example.com/'));

        $this->assertSame(
            'https://tenant-a.example.com',
            $manifest['ucp']['services']['dev.ucp.shopping'][0]['endpoint'],
        );
    }

    public function test_unconfigured_capabilities_are_not_advertised(): void
    {
        $manifest = $this->builder()->build(Request::create('https://store.example.com/'));

        // Catalog has a provider; checkout and cart do not.
        $this->assertArrayHasKey('dev.ucp.shopping.catalog', $manifest['ucp']['capabilities']);
        $this->assertArrayNotHasKey('dev.ucp.shopping.checkout', $manifest['ucp']['capabilities']);
        $this->assertArrayNotHasKey('dev.ucp.shopping.cart', $manifest['ucp']['capabilities']);
    }

    public function test_organization_is_omitted_until_a_name_is_configured(): void
    {
        $manifest = $this->builder()->build(Request::create('https://store.example.com/'));
        $this->assertArrayNotHasKey('organization', $manifest);

        config()->set('ucp.organization.name', 'Kuyumcu A');

        $manifest = $this->builder()->build(Request::create('https://store.example.com/'));
        $this->assertSame('Kuyumcu A', $manifest['organization']['name']);
    }

    /**
     * @param  Application  $app
     */
    protected function defineEnvironment($app): void
    {
        $app['config']->set('ucp.catalog_provider', FakeCatalogProvider::class);
    }

    private function builder(): ManifestBuilder
    {
        return $this->app->make(ManifestBuilder::class);
    }
}
