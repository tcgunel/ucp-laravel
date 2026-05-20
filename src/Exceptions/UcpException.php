<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\Exceptions;

use RuntimeException;
use Tcgunel\Ucp\Contracts\CatalogProvider;

/**
 * Base exception for misconfiguration and protocol errors raised by the
 * UCP package.
 */
class UcpException extends RuntimeException
{
    public static function invalidCatalogProvider(mixed $class): self
    {
        $given = is_string($class) ? $class : get_debug_type($class);

        return new self(sprintf(
            'The configured [ucp.catalog_provider] value [%s] must be a class name implementing %s.',
            $given,
            CatalogProvider::class,
        ));
    }
}
