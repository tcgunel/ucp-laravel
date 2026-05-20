<?php

declare(strict_types=1);

namespace Tcgunel\Ucp\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Parses the `UCP-Agent` request header (RFC 8941 dictionary structured
 * field) and exposes the calling agent's profile URL on the request
 * attribute bag under {@see UcpAgent::ATTRIBUTE}.
 *
 * The header is informational for the read-only catalog capability, so this
 * middleware never rejects a request. Apply it on the UCP routes when you
 * want agent context available downstream (logging, analytics, rate limits).
 */
final class UcpAgent
{
    /** Request attribute key holding the parsed agent profile URL. */
    public const ATTRIBUTE = 'ucp_agent_profile';

    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $profile = $this->parseProfile($request->headers->get('UCP-Agent'));

        if ($profile !== null) {
            $request->attributes->set(self::ATTRIBUTE, $profile);
        }

        return $next($request);
    }

    /**
     * Extract the `profile` member from a UCP-Agent header value.
     */
    private function parseProfile(?string $header): ?string
    {
        if ($header === null || $header === '') {
            return null;
        }

        // Structured-field dictionary member: profile="https://...".
        if (preg_match('/profile="([^"]+)"/', $header, $matches) === 1) {
            return $matches[1];
        }

        return null;
    }
}
