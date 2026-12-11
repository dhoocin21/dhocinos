<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ForceCanonicalHost
{
    /**
     * Enforce a single canonical HTTPS bare domain for public hosts so
     * visitors and search engines never land on insecure http:// or
     * duplicate www. URLs.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $host = strtolower($request->getHost());

        if ($this->isLocalHost($host)) {
            return $next($request);
        }

        $isWww = str_starts_with($host, 'www.');
        $isHttps = $request->isSecure()
            || strtolower((string) $request->header('X-Forwarded-Proto')) === 'https';

        if ($isWww || !$isHttps) {
            $canonicalHost = $isWww ? substr($host, 4) : $host;
            $url = 'https://' . $canonicalHost . $request->getRequestUri();

            return redirect()->away($url, 301);
        }

        return $next($request);
    }

    private function isLocalHost(string $host): bool
    {
        if (in_array($host, ['localhost', '127.0.0.1', '::1', '[::1]'], true)) {
            return true;
        }

        if (str_ends_with($host, '.local') || str_ends_with($host, '.test')) {
            return true;
        }

        if (filter_var($host, FILTER_VALIDATE_IP)) {
            return filter_var(
                $host,
                FILTER_VALIDATE_IP,
                FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE
            ) === false;
        }

        return false;
    }
}
