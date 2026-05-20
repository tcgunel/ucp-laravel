<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\DTO;

/**
 * An image or video associated with a product or variant. The first media
 * item in a list is treated by agents as the featured media.
 */
final readonly class Media
{
    public const IMAGE = 'image';

    public const VIDEO = 'video';

    public function __construct(
        public string $url,
        public string $type = self::IMAGE,
        public ?string $alt = null,
    ) {}

    public static function image(string $url, ?string $alt = null): self
    {
        return new self($url, self::IMAGE, $alt);
    }

    public static function video(string $url, ?string $alt = null): self
    {
        return new self($url, self::VIDEO, $alt);
    }

    /**
     * @return array<string, string>
     */
    public function toArray(): array
    {
        $data = [
            'url' => $this->url,
            'type' => $this->type,
        ];

        if ($this->alt !== null) {
            $data['alt'] = $this->alt;
        }

        return $data;
    }
}
