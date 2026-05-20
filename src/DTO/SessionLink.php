<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\DTO;

/**
 * A link an agent should surface to the shopper during checkout — terms of
 * service, privacy policy, returns policy, and similar.
 */
final readonly class SessionLink
{
    public const TERMS_OF_SERVICE = 'terms_of_service';

    public const PRIVACY_POLICY = 'privacy_policy';

    public const RETURN_POLICY = 'return_policy';

    public function __construct(
        public string $type,
        public string $url,
    ) {}

    /**
     * @return array{type: string, url: string}
     */
    public function toArray(): array
    {
        return [
            'type' => $this->type,
            'url' => $this->url,
        ];
    }
}
