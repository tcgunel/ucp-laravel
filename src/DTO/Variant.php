<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\DTO;

/**
 * A purchasable variant of a product. The variant id is the identifier an
 * agent uses as the line item in a future checkout capability.
 */
final readonly class Variant
{
    /**
     * @param  list<SelectedOption>  $options
     * @param  list<Media>  $media
     */
    public function __construct(
        public string $id,
        public string $title,
        public Money $price,
        public Availability $availability,
        public ?string $sku = null,
        public ?Money $listPrice = null,
        public array $options = [],
        public array $media = [],
        public ?string $url = null,
        public ?string $description = null,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [
            'id' => $this->id,
            'title' => $this->title,
            'price' => $this->price->toArray(),
            'availability' => $this->availability->toArray(),
        ];

        if ($this->sku !== null) {
            $data['sku'] = $this->sku;
        }

        if ($this->listPrice !== null) {
            $data['list_price'] = $this->listPrice->toArray();
        }

        if ($this->options !== []) {
            $data['options'] = array_map(
                static fn (SelectedOption $option): array => $option->toArray(),
                $this->options,
            );
        }

        if ($this->media !== []) {
            $data['media'] = array_map(
                static fn (Media $media): array => $media->toArray(),
                $this->media,
            );
        }

        if ($this->url !== null) {
            $data['url'] = $this->url;
        }

        if ($this->description !== null) {
            $data['description'] = $this->description;
        }

        return $data;
    }
}
