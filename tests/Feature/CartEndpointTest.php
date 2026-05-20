<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\Tests\Feature;

use Illuminate\Foundation\Application;
use Tcgunel\Ucp\Tests\FakeCartProvider;
use Tcgunel\Ucp\Tests\TestCase;

final class CartEndpointTest extends TestCase
{
    public function test_create_cart_returns_201_with_a_ucp_envelope(): void
    {
        $response = $this->postJson('/carts', [
            'line_items' => [
                ['item' => ['id' => 'ring-001'], 'quantity' => 2],
            ],
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('ucp.version', '2026-04-08')
            ->assertJsonPath('id', 'cart_001')
            ->assertJsonPath('currency', 'TRY')
            ->assertJsonPath('line_items.0.quantity', 2);
    }

    public function test_get_cart_returns_the_cart(): void
    {
        $this->getJson('/carts/cart_001')
            ->assertOk()
            ->assertJsonPath('id', 'cart_001');
    }

    public function test_get_unknown_cart_returns_404(): void
    {
        $this->getJson('/carts/does-not-exist')
            ->assertNotFound()
            ->assertJsonPath('messages.0.code', 'not_found');
    }

    public function test_update_cart_replaces_its_contents(): void
    {
        $this->putJson('/carts/cart_001', [
            'line_items' => [
                ['item' => ['id' => 'ring-001'], 'quantity' => 5],
            ],
        ])
            ->assertOk()
            ->assertJsonPath('line_items.0.quantity', 5);
    }

    public function test_cancel_cart(): void
    {
        $this->postJson('/carts/cart_001/cancel')
            ->assertOk()
            ->assertJsonPath('id', 'cart_001');
    }

    public function test_create_cart_rejects_a_non_integer_quantity(): void
    {
        $this->postJson('/carts', [
            'line_items' => [
                ['item' => ['id' => 'ring-001'], 'quantity' => 'lots'],
            ],
        ])->assertStatus(422);
    }

    /**
     * @param  Application  $app
     */
    protected function defineEnvironment($app): void
    {
        $app['config']->set('ucp.cart_provider', FakeCartProvider::class);
    }
}
