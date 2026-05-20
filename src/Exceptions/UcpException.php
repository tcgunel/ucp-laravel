<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\Exceptions;

use RuntimeException;

/**
 * Base exception for misconfiguration and protocol errors raised by the
 * UCP package.
 */
class UcpException extends RuntimeException
{
    public static function invalidProvider(string $configKey, string $contract, mixed $class): self
    {
        $given = is_string($class) ? $class : get_debug_type($class);

        return new self(sprintf(
            'The configured [ucp.%s] value [%s] must be a class name implementing %s.',
            $configKey,
            $given,
            $contract,
        ));
    }
}
