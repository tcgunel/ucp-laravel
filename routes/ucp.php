<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Tcgunel\Ucp\Http\Controllers\CartController;
use Tcgunel\Ucp\Http\Controllers\CatalogController;
use Tcgunel\Ucp\Http\Controllers\CheckoutController;
use Tcgunel\Ucp\Http\Controllers\IdentityController;
use Tcgunel\Ucp\Http\Controllers\ManifestController;
use Tcgunel\Ucp\Http\Controllers\OrderController;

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
| The configured middleware applies to BOTH the well-known documents and the
| capability endpoints, so adding tenancy-initialization middleware here is
| enough to make the whole UCP surface tenant-aware. Keep the manifest and
| OAuth metadata publicly reachable: do not place authentication middleware
| in `ucp.route.middleware`.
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
    // Well-known documents — fixed paths, never prefixed.
    Route::get('.well-known/ucp', ManifestController::class)->name('manifest');
    Route::get('.well-known/oauth-authorization-server', [IdentityController::class, 'authorizationServer'])
        ->name('identity.authorization-server');
    Route::get('.well-known/oauth-protected-resource', [IdentityController::class, 'protectedResource'])
        ->name('identity.protected-resource');

    Route::prefix($prefix)->group(function (): void {
        // Catalog capability — dev.ucp.shopping.catalog.
        Route::post('catalog/search', [CatalogController::class, 'search'])->name('catalog.search');
        Route::post('catalog/lookup', [CatalogController::class, 'lookup'])->name('catalog.lookup');
        Route::post('catalog/product', [CatalogController::class, 'product'])->name('catalog.product');

        // Cart capability — dev.ucp.shopping.cart.
        Route::post('carts', [CartController::class, 'store'])->name('cart.store');
        Route::get('carts/{id}', [CartController::class, 'show'])->name('cart.show');
        Route::put('carts/{id}', [CartController::class, 'update'])->name('cart.update');
        Route::post('carts/{id}/cancel', [CartController::class, 'cancel'])->name('cart.cancel');

        // Checkout capability — dev.ucp.shopping.checkout.
        Route::post('checkout-sessions', [CheckoutController::class, 'store'])->name('checkout.store');
        Route::get('checkout-sessions/{id}', [CheckoutController::class, 'show'])->name('checkout.show');
        Route::put('checkout-sessions/{id}', [CheckoutController::class, 'update'])->name('checkout.update');
        Route::post('checkout-sessions/{id}/complete', [CheckoutController::class, 'complete'])->name('checkout.complete');
        Route::post('checkout-sessions/{id}/cancel', [CheckoutController::class, 'cancel'])->name('checkout.cancel');

        // Order capability — dev.ucp.shopping.order.
        Route::get('orders/{id}', [OrderController::class, 'show'])->name('order.show');
    });
});
