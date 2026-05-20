<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\Http\Controllers;

use Illuminate\Contracts\Config\Repository as Config;
use Illuminate\Http\JsonResponse;

/**
 * Shared base for the UCP capability controllers: the protocol version
 * lookup and a JSON responder that applies the encoding options UCP
 * payloads need.
 */
abstract class UcpController
{
    public function __construct(protected readonly Config $config) {}

    protected function version(): string
    {
        $version = $this->config->get('ucp.version', '2026-04-08');

        return is_string($version) ? $version : '2026-04-08';
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    protected function respond(array $payload, int $status = 200): JsonResponse
    {
        return response()->json($payload, $status, [], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }
}
