<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\Http\Controllers;

use Illuminate\Contracts\Config\Repository as Config;
use Illuminate\Http\JsonResponse;
use Tcgunel\Ucp\Contracts\CatalogProvider;
use Tcgunel\Ucp\DTO\Product;
use Tcgunel\Ucp\Http\Requests\LookupRequest;
use Tcgunel\Ucp\Http\Requests\ProductRequest;
use Tcgunel\Ucp\Http\Requests\SearchRequest;
use Tcgunel\Ucp\Support\Capability;
use Tcgunel\Ucp\Support\Envelope;

/**
 * Implements the UCP Catalog capability (dev.ucp.shopping.catalog) over the
 * REST binding: search, lookup and product detail.
 *
 * The controller only translates between HTTP and the {@see CatalogProvider}
 * contract — all product data and business logic live in the provider the
 * host application supplies.
 */
final class CatalogController
{
    public function __construct(
        private readonly CatalogProvider $catalog,
        private readonly Config $config,
    ) {}

    public function search(SearchRequest $request): JsonResponse
    {
        $result = $this->catalog->search($request->toQuery());

        return $this->respond([
            'ucp' => Envelope::for($this->version(), Capability::CATALOG_SEARCH),
            'products' => $this->mapProducts($result->products),
            'pagination' => [
                'cursor' => $result->cursor,
                'has_next_page' => $result->hasNextPage,
            ],
        ]);
    }

    public function lookup(LookupRequest $request): JsonResponse
    {
        $products = $this->catalog->lookup($request->ids(), $request->context());

        return $this->respond([
            'ucp' => Envelope::for($this->version(), Capability::CATALOG_LOOKUP),
            'products' => $this->mapProducts($products),
        ]);
    }

    public function product(ProductRequest $request): JsonResponse
    {
        $product = $this->catalog->product(
            $request->productId(),
            $request->selectedOptions(),
            $request->preferences(),
            $request->context(),
        );

        if (! $product instanceof Product) {
            return $this->respond([
                'ucp' => Envelope::for($this->version(), Capability::CATALOG_LOOKUP),
                'product' => null,
                'messages' => [[
                    'type' => 'not_found',
                    'text' => "No product matches id [{$request->productId()}].",
                ]],
            ], 404);
        }

        return $this->respond([
            'ucp' => Envelope::for($this->version(), Capability::CATALOG_LOOKUP),
            'product' => $product->toArray(),
        ]);
    }

    /**
     * @param  list<Product>  $products
     * @return list<array<string, mixed>>
     */
    private function mapProducts(array $products): array
    {
        return array_map(
            static fn (Product $product): array => $product->toArray(),
            $products,
        );
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function respond(array $payload, int $status = 200): JsonResponse
    {
        return response()->json($payload, $status, [], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    private function version(): string
    {
        $version = $this->config->get('ucp.version', '2026-04-08');

        return is_string($version) ? $version : '2026-04-08';
    }
}
