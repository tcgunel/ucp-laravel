<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\DTO;

/**
 * A product as exposed to UCP shopping agents. Maps onto the
 * dev.ucp.shopping.catalog product schema.
 */
final readonly class Product
{
    /**
     * @param  list<Variant>  $variants
     * @param  list<string>  $categories
     * @param  list<Media>  $media
     * @param  list<ProductOption>  $options
     * @param  list<string>  $tags
     * @param  array<string, mixed>  $metadata
     */
    public function __construct(
        public string $id,
        public string $title,
        public string $description,
        public PriceRange $priceRange,
        public array $variants,
        public ?string $handle = null,
        public ?string $url = null,
        public array $categories = [],
        public ?PriceRange $listPriceRange = null,
        public array $media = [],
        public array $options = [],
        public ?float $rating = null,
        public array $tags = [],
        public array $metadata = [],
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'price_range' => $this->priceRange->toArray(),
            'variants' => array_map(
                static fn (Variant $variant): array => $variant->toArray(),
                $this->variants,
            ),
        ];

        if ($this->handle !== null) {
            $data['handle'] = $this->handle;
        }

        if ($this->url !== null) {
            $data['url'] = $this->url;
        }

        if ($this->categories !== []) {
            $data['categories'] = $this->categories;
        }

        if ($this->listPriceRange !== null) {
            $data['list_price_range'] = $this->listPriceRange->toArray();
        }

        if ($this->media !== []) {
            $data['media'] = array_map(
                static fn (Media $media): array => $media->toArray(),
                $this->media,
            );
        }

        if ($this->options !== []) {
            $data['options'] = array_map(
                static fn (ProductOption $option): array => $option->toArray(),
                $this->options,
            );
        }

        if ($this->rating !== null) {
            $data['rating'] = $this->rating;
        }

        if ($this->tags !== []) {
            $data['tags'] = $this->tags;
        }

        if ($this->metadata !== []) {
            $data['metadata'] = $this->metadata;
        }

        return $data;
    }
}
