<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\Tests\Feature;

use Illuminate\Foundation\Application;
use Tcgunel\Ucp\Tests\FakeCatalogProvider;
use Tcgunel\Ucp\Tests\TestCase;

final class CatalogEndpointTest extends TestCase
{
    public function test_search_returns_products_with_a_ucp_envelope(): void
    {
        $response = $this->postJson('/catalog/search', ['query' => 'altın']);

        $response
            ->assertOk()
            ->assertJsonPath('ucp.version', '2026-04-08')
            ->assertJsonPath('products.0.id', 'ring-001')
            ->assertJsonPath('products.0.price_range.min.amount', 149900)
            ->assertJsonPath('pagination.has_next_page', true);
    }

    public function test_search_envelope_declares_the_search_operation(): void
    {
        $capabilities = $this->postJson('/catalog/search', [])->json('ucp.capabilities');

        $this->assertArrayHasKey('dev.ucp.shopping.catalog.search', $capabilities);
    }

    public function test_search_rejects_an_oversized_pagination_limit(): void
    {
        $this->postJson('/catalog/search', ['pagination' => ['limit' => 9999]])
            ->assertStatus(422);
    }

    public function test_lookup_returns_the_requested_products(): void
    {
        $this->postJson('/catalog/lookup', ['ids' => ['ring-001']])
            ->assertOk()
            ->assertJsonPath('products.0.id', 'ring-001');
    }

    public function test_lookup_omits_unknown_ids(): void
    {
        $this->postJson('/catalog/lookup', ['ids' => ['missing-product']])
            ->assertOk()
            ->assertJsonCount(0, 'products');
    }

    public function test_lookup_requires_at_least_one_id(): void
    {
        $this->postJson('/catalog/lookup', [])->assertStatus(422);
    }

    public function test_product_returns_full_detail(): void
    {
        $this->postJson('/catalog/product', ['id' => 'ring-001'])
            ->assertOk()
            ->assertJsonPath('product.id', 'ring-001')
            ->assertJsonPath('product.variants.0.sku', 'ALY-22-54');
    }

    public function test_product_returns_404_for_an_unknown_id(): void
    {
        $this->postJson('/catalog/product', ['id' => 'missing-product'])
            ->assertNotFound()
            ->assertJsonPath('product', null)
            ->assertJsonPath('messages.0.type', 'not_found');
    }

    /**
     * @param  Application  $app
     */
    protected function defineEnvironment($app): void
    {
        $app['config']->set('ucp.catalog_provider', FakeCatalogProvider::class);
    }
}
