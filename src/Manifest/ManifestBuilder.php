<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\Manifest;

use Illuminate\Contracts\Config\Repository as Config;
use Illuminate\Http\Request;
use Tcgunel\Ucp\Ucp;

/**
 * Assembles the UCP discovery manifest served at /.well-known/ucp.
 *
 * The manifest is built from config('ucp') plus the incoming request — the
 * advertised service endpoint is derived from the request host, so multi-
 * domain and multi-tenant applications work with no extra wiring. A resolver
 * registered through {@see Ucp::resolveManifestUsing()} gets the final say,
 * which is the per-tenant customization hook.
 */
final class ManifestBuilder
{
    public function __construct(private readonly Config $config) {}

    /**
     * @return array<string, mixed>
     */
    public function build(Request $request): array
    {
        $manifest = [
            'ucp' => [
                'version' => $this->version(),
                'services' => $this->services($request),
                'capabilities' => $this->capabilities(),
            ],
            'signing_keys' => $this->signingKeys(),
        ];

        $organization = $this->organization();

        if ($organization !== null) {
            $manifest['organization'] = $organization;
        }

        $resolver = Ucp::manifestResolver();

        if ($resolver !== null) {
            return $resolver($manifest, $request);
        }

        return $manifest;
    }

    private function version(): string
    {
        $version = $this->config->get('ucp.version', '2026-04-08');

        return is_string($version) ? $version : '2026-04-08';
    }

    /**
     * @return array<string, list<array<string, string>>>
     */
    private function services(Request $request): array
    {
        $name = $this->config->get('ucp.service.name', 'dev.ucp.shopping');
        $spec = $this->config->get('ucp.service.spec', '');
        $prefix = $this->config->get('ucp.route.prefix', '');

        $endpoint = rtrim($request->getSchemeAndHttpHost(), '/');

        if (is_string($prefix) && trim($prefix, '/') !== '') {
            $endpoint .= '/'.trim($prefix, '/');
        }

        return [
            (is_string($name) ? $name : 'dev.ucp.shopping') => [
                [
                    'version' => $this->version(),
                    'spec' => is_string($spec) ? $spec : '',
                    'transport' => 'rest',
                    'endpoint' => $endpoint,
                ],
            ],
        ];
    }

    /**
     * @return array<string, list<array<string, string>>>
     */
    private function capabilities(): array
    {
        $configured = $this->config->get('ucp.capabilities', []);

        if (! is_array($configured)) {
            return [];
        }

        $capabilities = [];

        foreach ($configured as $identifier => $definition) {
            if (! is_string($identifier) || ! is_array($definition)) {
                continue;
            }

            $entry = ['version' => $this->version()];

            foreach (['version', 'spec', 'schema'] as $key) {
                if (isset($definition[$key]) && is_string($definition[$key])) {
                    $entry[$key] = $definition[$key];
                }
            }

            $capabilities[$identifier] = [$entry];
        }

        return $capabilities;
    }

    /**
     * @return list<array<array-key, mixed>>
     */
    private function signingKeys(): array
    {
        $keys = $this->config->get('ucp.signing_keys', []);

        if (! is_array($keys)) {
            return [];
        }

        $result = [];

        foreach ($keys as $key) {
            if (is_array($key)) {
                $result[] = $key;
            }
        }

        return $result;
    }

    /**
     * @return array<string, string>|null
     */
    private function organization(): ?array
    {
        $organization = $this->config->get('ucp.organization', []);

        if (! is_array($organization)) {
            return null;
        }

        $name = $organization['name'] ?? null;

        if (! is_string($name) || $name === '') {
            return null;
        }

        $result = ['name' => $name];

        foreach (['url', 'logo', 'description'] as $key) {
            if (isset($organization[$key]) && is_string($organization[$key])) {
                $result[$key] = $organization[$key];
            }
        }

        return $result;
    }
}
