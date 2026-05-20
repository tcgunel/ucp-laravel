# Multi-tenancy

The package is designed for multi-tenant SaaS, where one application serves many
storefronts — each its own UCP "merchant" with its own catalog and manifest.

You implement UCP **once**, at the platform layer; every tenant becomes
agent-discoverable.

## What works automatically

The service `endpoint` advertised in the manifest is derived from the **incoming
request host**. A request to `https://tenant-a.com/.well-known/ucp` advertises
`tenant-a.com`; `https://tenant-b.com/...` advertises `tenant-b.com`. No configuration
needed.

What remains is making the manifest and catalog **resolve the right tenant**, and
return **that tenant's** products.

## Making the routes tenant-aware

The `ucp.route.middleware` stack is applied to the manifest *and* the catalog
endpoints. So the simplest approach is to add your tenancy-initialization middleware to
it.

### Option 1 — middleware (recommended)

```php
// config/ucp.php
'route' => [
    'register'   => true,
    'middleware' => ['api', \Stancl\Tenancy\Middleware\InitializeTenancyByDomain::class],
],
```

Both `/.well-known/ucp` and `/catalog/*` now boot the tenant before running. Done.

### Option 2 — mount inside your own tenant group

For full control, disable auto-registration and `require` the route file inside an
existing tenant-scoped group:

```php
// config/ucp.php
'route' => ['register' => false],
```

```php
// routes/tenant.php
Route::middleware([
    'api',
    \Stancl\Tenancy\Middleware\InitializeTenancyByDomain::class,
])->group(function () {
    require base_path('vendor/tcgunel/ucp-laravel/routes/ucp.php');
});
```

The route file is self-contained and nests cleanly inside any group.

## A tenant-aware catalog provider

Because the provider is resolved from the container *per request* — after the tenancy
middleware has run — it naturally scopes to the current tenant. If your models use a
global tenant scope (e.g. a `BelongsToTenant` trait), no special handling is required:

```php
final class EloquentCatalogProvider implements CatalogProvider
{
    public function search(SearchQuery $query): SearchResult
    {
        // Already scoped to the current tenant by the global scope.
        $listings = Product::query()->limit($query->pagination->limit)->get();
        // ...
    }
}
```

If you need the tenant explicitly, type-hint it — the container injects it:

```php
public function __construct(private readonly Tenant $tenant) {}
```

## A per-tenant manifest

Capability declarations and spec URLs are identical for every tenant, so the default
manifest is already correct per host. To inject **tenant-specific** values — an
organization block, tenant signing keys — register a resolver. It receives the built
manifest and the request, and returns the final manifest:

```php
// A service provider's boot() method
use Tcgunel\Ucp\Ucp;

Ucp::resolveManifestUsing(function (array $manifest, $request) {
    $tenant = tenant(); // resolved by the time the route runs

    $manifest['organization'] = [
        'name' => $tenant->name,
        'url'  => $tenant->primary_url,
        'logo' => $tenant->logo_url,
    ];

    return $manifest;
});
```

The resolver runs on every manifest request, so it always reflects the current tenant.

## Checklist

1. Add tenancy middleware to `ucp.route.middleware` (Option 1) — or mount the routes in
   your tenant group (Option 2).
2. Ensure your `CatalogProvider` returns only the current tenant's products — a global
   model scope handles this for free.
3. Optionally register `Ucp::resolveManifestUsing()` for per-tenant manifest metadata.
4. Test with two tenant hosts and confirm each manifest advertises its own endpoint and
   each catalog returns its own products.
