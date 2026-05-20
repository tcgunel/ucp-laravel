<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\DTO;

/**
 * Buyer context an agent may attach to a catalog request, used for
 * locale- and region-aware pricing, availability and copy.
 */
final readonly class RequestContext
{
    public function __construct(
        public ?string $addressCountry = null,
        public ?string $addressRegion = null,
        public ?string $language = null,
    ) {}
}
