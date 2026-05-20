<?php

declare(strict_types=1);

namespace Tcgunel\Ucp;

use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\ServiceProvider;
use Tcgunel\Ucp\Contracts\CartProvider;
use Tcgunel\Ucp\Contracts\CatalogProvider;
use Tcgunel\Ucp\Contracts\CheckoutProvider;
use Tcgunel\Ucp\Exceptions\UcpException;
use Tcgunel\Ucp\Manifest\ManifestBuilder;

final class UcpServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/ucp.php', 'ucp');

        $this->app->singleton(ManifestBuilder::class);

        // Each capability contract resolves to the host-configured provider.
        // A host may also bind a contract directly to override these.
        $this->app->bind(CatalogProvider::class, static function (Application $app): CatalogProvider {
            $class = config('ucp.catalog_provider');

            if (! is_string($class) || ! is_a($class, CatalogProvider::class, true)) {
                throw UcpException::invalidProvider('catalog_provider', CatalogProvider::class, $class);
            }

            return $app->make($class);
        });

        $this->app->bind(CartProvider::class, static function (Application $app): CartProvider {
            $class = config('ucp.cart_provider');

            if (! is_string($class) || ! is_a($class, CartProvider::class, true)) {
                throw UcpException::invalidProvider('cart_provider', CartProvider::class, $class);
            }

            return $app->make($class);
        });

        $this->app->bind(CheckoutProvider::class, static function (Application $app): CheckoutProvider {
            $class = config('ucp.checkout_provider');

            if (! is_string($class) || ! is_a($class, CheckoutProvider::class, true)) {
                throw UcpException::invalidProvider('checkout_provider', CheckoutProvider::class, $class);
            }

            return $app->make($class);
        });
    }

    public function boot(): void
    {
        if ((bool) config('ucp.route.register', true)) {
            $this->loadRoutesFrom(__DIR__.'/../routes/ucp.php');
        }

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/ucp.php' => $this->app->configPath('ucp.php'),
            ], 'ucp-config');
        }
    }
}
