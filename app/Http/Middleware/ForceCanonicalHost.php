<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ForceCanonicalHost
{
    /**
     * Redirect the www host to the bare domain so search engines index
     * a single canonical host instead of splitting ranking signals
     * between www.hyundaisurabaya.com and hyundaisurabaya.com.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $host = $request->getHost();

        if (str_starts_with($host, 'www.')) {
            $canonicalHost = substr($host, 4);
            $scheme = app()->environment('production') ? 'https' : $request->getScheme();
            $url = $scheme . '://' . $canonicalHost . $request->getRequestUri();

            return redirect()->away($url, 301);
        }

        return $next($request);
    }
}
