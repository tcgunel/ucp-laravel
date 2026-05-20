<?php

declare(strict_types=1);

namespace Tcgunel\Ucp;

use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\ServiceProvider;
use Tcgunel\Ucp\Contracts\CatalogProvider;
use Tcgunel\Ucp\Exceptions\UcpException;
use Tcgunel\Ucp\Manifest\ManifestBuilder;

final class UcpServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/ucp.php', 'ucp');

        $this->app->singleton(ManifestBuilder::class);

        // Resolve the host application's catalog provider from config. A host
        // may also bind the CatalogProvider contract directly to override this.
        $this->app->bind(CatalogProvider::class, static function (Application $app): CatalogProvider {
            $class = config('ucp.catalog_provider');

            if (! is_string($class) || ! is_a($class, CatalogProvider::class, true)) {
                throw UcpException::invalidCatalogProvider($class);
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
