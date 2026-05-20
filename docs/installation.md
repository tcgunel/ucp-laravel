# Installation

## Requirements

- PHP 8.2 or higher
- Laravel 11, 12 or 13

## Install with Composer

### From Packagist

Once the package is published:

```bash
composer require tcgunel/ucp-laravel
```

### From a path repository

When developing the package alongside a host application — for example several
storefronts in sibling directories — register it as a path repository in the host
app's `composer.json`:

```json
{
    "repositories": [
        { "type": "path", "url": "../ucp-laravel" }
    ]
}
```

```bash
composer require tcgunel/ucp-laravel:@dev
```

Composer symlinks the package, so edits are picked up immediately.

### From a private VCS repository

```json
{
    "repositories": [
        { "type": "vcs", "url": "git@github.com:tcgunel/ucp-laravel.git" }
    ]
}
```

```bash
composer require tcgunel/ucp-laravel
```

## Service provider

`Tcgunel\Ucp\UcpServiceProvider` is registered automatically through Laravel package
discovery — there is no manual step.

## Publish the configuration

The package ships with working defaults. Publish the config file only when you need to
change them:

```bash
php artisan vendor:publish --tag=ucp-config
```

This creates `config/ucp.php`. Every key is documented in
[configuration.md](configuration.md).

## What the package registers

| Registered | Detail |
|------------|--------|
| Config | `config('ucp.*')`, merged from the package default |
| Routes | `GET /.well-known/ucp` and `POST /catalog/{search,lookup,product}` |
| Container binding | `CatalogProvider::class` → the class named in `ucp.catalog_provider` |
| Singleton | `ManifestBuilder::class` |

## Verify the install

```bash
php artisan route:list --path=catalog
curl -s http://your-app.test/.well-known/ucp
```

The manifest responds before you write any code. The catalog endpoints are live too —
they return empty result sets until you configure a
[catalog provider](catalog-provider.md).

## Next steps

1. [Implement a catalog provider](catalog-provider.md).
2. [Review the configuration](configuration.md).
3. Running a multi-tenant app? See [multi-tenancy.md](multi-tenancy.md).
