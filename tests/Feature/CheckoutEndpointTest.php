<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\Tests\Feature;

use Illuminate\Foundation\Application;
use Tcgunel\Ucp\Tests\FakeCheckoutProvider;
use Tcgunel\Ucp\Tests\TestCase;

final class CheckoutEndpointTest extends TestCase
{
    public function test_create_checkout_session(): void
    {
        $response = $this->postJson('/checkout-sessions', [
            'line_items' => [
                ['item' => ['id' => 'ring-001'], 'quantity' => 1],
            ],
            'buyer' => ['email' => 'alyans@example.com'],
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('id', 'chk_001')
            ->assertJsonPath('status', 'ready_for_complete')
            ->assertJsonPath('currency', 'TRY');
    }

    public function test_get_checkout_session(): void
    {
        $this->getJson('/checkout-sessions/chk_001')
            ->assertOk()
            ->assertJsonPath('id', 'chk_001');
    }

    public function test_unknown_session_returns_404(): void
    {
        $this->getJson('/checkout-sessions/does-not-exist')
            ->assertNotFound()
            ->assertJsonPath('messages.0.code', 'not_found');
    }

    public function test_update_checkout_session(): void
    {
        $this->putJson('/checkout-sessions/chk_001', [
            'line_items' => [
                ['item' => ['id' => 'ring-001'], 'quantity' => 3],
            ],
        ])
            ->assertOk()
            ->assertJsonPath('line_items.0.quantity', 3);
    }

    public function test_complete_checkout_produces_an_order(): void
    {
        $this->postJson('/checkout-sessions/chk_001/complete', [
            'payment' => [
                'instruments' => [
                    ['id' => 'pi_1', 'handler_id' => 'handler_1', 'type' => 'card', 'selected' => true],
                ],
            ],
        ])
            ->assertOk()
            ->assertJsonPath('status', 'completed')
            ->assertJsonPath('order.id', 'order_001');
    }

    public function test_complete_with_an_ap2_mandate_echoes_it_back(): void
    {
        $this->postJson('/checkout-sessions/chk_001/complete', [
            'payment' => [
                'instruments' => [
                    ['id' => 'pi_1', 'handler_id' => 'handler_1', 'type' => 'card'],
                ],
            ],
            'ap2' => ['checkout_mandate' => 'eyJ.signed.checkout-mandate'],
        ])
            ->assertOk()
            ->assertJsonPath('status', 'completed')
            ->assertJsonPath('ap2.checkout_mandate', 'eyJ.signed.checkout-mandate');
    }

    public function test_cancel_checkout_session(): void
    {
        $this->postJson('/checkout-sessions/chk_001/cancel')
            ->assertOk()
            ->assertJsonPath('status', 'canceled');
    }

    public function test_checkout_capability_is_advertised_when_its_provider_is_configured(): void
    {
        $capabilities = $this->getJson('/.well-known/ucp')->json('ucp.capabilities');

        $this->assertArrayHasKey('dev.ucp.shopping.checkout', $capabilities);
        $this->assertArrayHasKey('dev.ucp.shopping.fulfillment', $capabilities);
    }

    /**
     * @param  Application  $app
     */
    protected function defineEnvironment($app): void
    {
        $app['config']->set('ucp.checkout_provider', FakeCheckoutProvider::class);
    }
}
