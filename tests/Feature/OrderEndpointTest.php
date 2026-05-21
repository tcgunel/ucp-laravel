<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\Tests\Feature;

use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Http;
use Tcgunel\Ucp\DTO\Order;
use Tcgunel\Ucp\Order\OrderWebhookDispatcher;
use Tcgunel\Ucp\Tests\FakeOrderProvider;
use Tcgunel\Ucp\Tests\TestCase;

final class OrderEndpointTest extends TestCase
{
    public function test_get_order_returns_the_order(): void
    {
        $this->getJson('/orders/order_001')
            ->assertOk()
            ->assertJsonPath('ucp.version', '2026-04-08')
            ->assertJsonPath('id', 'order_001')
            ->assertJsonPath('checkout_id', 'chk_001')
            ->assertJsonPath('line_items.0.status', 'fulfilled');
    }

    public function test_get_unknown_order_returns_404(): void
    {
        $this->getJson('/orders/does-not-exist')
            ->assertNotFound()
            ->assertJsonPath('messages.0.code', 'not_found');
    }

    public function test_order_capability_is_advertised_when_its_provider_is_configured(): void
    {
        $capabilities = $this->getJson('/.well-known/ucp')->json('ucp.capabilities');

        $this->assertArrayHasKey('dev.ucp.shopping.order', $capabilities);
    }

    public function test_webhook_dispatcher_posts_an_order_event(): void
    {
        config()->set('ucp.order.webhook_url', 'https://platform.example.com/webhooks/ucp');
        Http::fake(['*' => Http::response('', 200)]);

        $order = (new FakeOrderProvider)->find('order_001');
        $this->assertInstanceOf(Order::class, $order);

        $dispatched = $this->app->make(OrderWebhookDispatcher::class)->dispatch($order, 'order.shipped');

        $this->assertTrue($dispatched);
        Http::assertSent(fn ($request): bool => $request->url() === 'https://platform.example.com/webhooks/ucp'
            && $request->hasHeader('Content-Digest')
            && str_contains((string) $request->body(), 'order.shipped'));
    }

    public function test_webhook_dispatch_is_skipped_without_a_configured_url(): void
    {
        $order = (new FakeOrderProvider)->find('order_001');
        $this->assertInstanceOf(Order::class, $order);

        $this->assertFalse($this->app->make(OrderWebhookDispatcher::class)->dispatch($order));
    }

    /**
     * @param  Application  $app
     */
    protected function defineEnvironment($app): void
    {
        $app['config']->set('ucp.order_provider', FakeOrderProvider::class);
    }
}
