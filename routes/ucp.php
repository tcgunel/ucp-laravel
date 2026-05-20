<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Tcgunel\Ucp\Http\Controllers\CatalogController;
use Tcgunel\Ucp\Http\Controllers\ManifestController;

/*
|--------------------------------------------------------------------------
| UCP Routes
|--------------------------------------------------------------------------
|
| This file is self-contained: it reads its own prefix / domain / middleware
| from config('ucp.route'). The package loads it automatically when
| `ucp.route.register` is true. For multi-tenant apps you may instead set
| that flag to false and `require` this file inside your own tenant route
| group — see docs/multi-tenancy.md.
|
| The configured middleware applies to BOTH the manifest and the catalog
| endpoints, so adding tenancy-initialization middleware here is enough to
| make the whole UCP surface tenant-aware. Keep the manifest publicly
| reachable: do not place authentication middleware in `ucp.route.middleware`.
|
*/

$domainConfig = config('ucp.route.domain');
$domain = is_string($domainConfig) && $domainConfig !== '' ? $domainConfig : null;

$prefixConfig = config('ucp.route.prefix', '');
$prefix = is_string($prefixConfig) ? trim($prefixConfig, '/') : '';

$middlewareConfig = config('ucp.route.middleware', ['api']);
$middleware = is_array($middlewareConfig) ? $middlewareConfig : ['api'];

$group = Route::name('ucp.')->middleware($middleware);

if ($domain !== null) {
    $group = $group->domain($domain);
}

$group->group(function () use ($prefix): void {
    // Discovery manifest — fixed well-known path, never prefixed.
    Route::get('.well-known/ucp', ManifestController::class)->name('manifest');

    // Catalog capability — dev.ucp.shopping.catalog.
    Route::prefix($prefix)->group(function (): void {
        Route::post('catalog/search', [CatalogController::class, 'search'])->name('catalog.search');
        Route::post('catalog/lookup', [CatalogController::class, 'lookup'])->name('catalog.lookup');
        Route::post('catalog/product', [CatalogController::class, 'product'])->name('catalog.product');
    });
});
