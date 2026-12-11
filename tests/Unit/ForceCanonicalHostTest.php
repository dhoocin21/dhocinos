<?php

namespace Tests\Unit;

use App\Http\Middleware\ForceCanonicalHost;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Tests\TestCase;

class ForceCanonicalHostTest extends TestCase
{
    public function test_redirects_http_bare_domain_to_https(): void
    {
        $middleware = new ForceCanonicalHost();
        $request = Request::create('http://hyundaisurabaya.com/promo?utm_source=google', 'GET');

        $response = $middleware->handle($request, fn () => new Response('ok', 200));

        $this->assertSame(301, $response->getStatusCode());
        $this->assertSame('https://hyundaisurabaya.com/promo?utm_source=google', $response->headers->get('Location'));
    }

    public function test_redirects_http_www_to_https_bare_domain(): void
    {
        $middleware = new ForceCanonicalHost();
        $request = Request::create('http://www.hyundaisurabaya.com/pricelist', 'GET');

        $response = $middleware->handle($request, fn () => new Response('ok', 200));

        $this->assertSame(301, $response->getStatusCode());
        $this->assertSame('https://hyundaisurabaya.com/pricelist', $response->headers->get('Location'));
    }

    public function test_redirects_https_www_to_https_bare_domain(): void
    {
        $middleware = new ForceCanonicalHost();
        $request = Request::create('https://www.hyundaisurabaya.com/', 'GET');

        $response = $middleware->handle($request, fn () => new Response('ok', 200));

        $this->assertSame(301, $response->getStatusCode());
        $this->assertSame('https://hyundaisurabaya.com/', $response->headers->get('Location'));
    }

    public function test_allows_https_bare_domain_through(): void
    {
        $middleware = new ForceCanonicalHost();
        $request = Request::create('https://hyundaisurabaya.com/', 'GET');

        $response = $middleware->handle($request, fn () => new Response('ok', 200));

        $this->assertSame(200, $response->getStatusCode());
    }

    public function test_allows_forwarded_https_from_cloudflare_tunnel_through(): void
    {
        $middleware = new ForceCanonicalHost();
        $request = Request::create('http://hyundaisurabaya.com/', 'GET', [], [], [], [
            'HTTP_X_FORWARDED_PROTO' => 'https',
        ]);

        $response = $middleware->handle($request, fn () => new Response('ok', 200));

        $this->assertSame(200, $response->getStatusCode());
    }

    public function test_allows_local_and_lan_hosts_over_http(): void
    {
        $middleware = new ForceCanonicalHost();

        foreach (['http://127.0.0.1:8000/', 'http://localhost:8000/', 'http://192.168.1.50:8000/'] as $url) {
            $request = Request::create($url, 'GET');
            $response = $middleware->handle($request, fn () => new Response('ok', 200));
            $this->assertSame(200, $response->getStatusCode(), "Failed asserting local host allowed: {$url}");
        }
    }
}
