<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\Support;

/**
 * Builds the "ucp" envelope object that every UCP response body carries
 * alongside its payload, declaring the protocol version and the
 * capabilities/operations the response exercised.
 */
final class Envelope
{
    /**
     * @param  string  ...$capabilities  Capability or operation identifiers.
     * @return array{version: string, capabilities: array<string, list<array{version: string}>>}
     */
    public static function for(string $version, string ...$capabilities): array
    {
        $declared = [];

        foreach ($capabilities as $capability) {
            $declared[$capability] = [['version' => $version]];
        }

        return [
            'version' => $version,
            'capabilities' => $declared,
        ];
    }
}
