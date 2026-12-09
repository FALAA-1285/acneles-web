<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Vite;
use Symfony\Component\HttpFoundation\Response;

/**
 * Header keamanan untuk setiap respons (port dari `headers()` di next.config.ts).
 *
 * Content Security Policy tanpa nonce:
 * - 'unsafe-inline' dibutuhkan skrip kecil di <head> dan atribut style inline
 * - blob: untuk pratinjau foto yang diunggah, media-src untuk video hero
 * - connect-src 'self': browser hanya bicara ke /api/predict, bukan langsung ke backend
 * - saat `npm run dev` (Vite hot), alamat server Vite ikut diizinkan
 */
class HeaderKeamanan
{
    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('Content-Security-Policy', $this->csp());
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(self), microphone=(), geolocation=()');
        // hanya berpengaruh saat situs diakses lewat HTTPS
        $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');

        return $response;
    }

    private function csp(): string
    {
        [$vite, $viteSocket] = $this->sumberVite();

        return implode('; ', [
            "default-src 'self'",
            trim("script-src 'self' 'unsafe-inline' {$vite}"),
            trim("style-src 'self' 'unsafe-inline' {$vite}"),
            'img-src \'self\' blob: data:',
            "media-src 'self'",
            trim("font-src 'self' data: {$vite}"),
            trim("connect-src 'self' {$vite} {$viteSocket}"),
            "object-src 'none'",
            "base-uri 'self'",
            "form-action 'self'",
            "frame-ancestors 'self'",
        ]);
    }

    /**
     * Sumber tambahan untuk server pengembangan Vite (hanya saat file public/hot ada).
     *
     * @return array{0: string, 1: string}
     */
    private function sumberVite(): array
    {
        if (! Vite::isRunningHot()) {
            return ['', ''];
        }

        $url = trim((string) @file_get_contents(public_path('hot')));
        $bagian = parse_url($url);
        $skema = $bagian['scheme'] ?? 'http';
        $host = $bagian['host'] ?? '';
        $port = isset($bagian['port']) ? ':'.$bagian['port'] : '';
        $socket = $skema === 'https' ? 'wss' : 'ws';

        // Alamat IPv6 (mis. [::1]) tidak bisa ditulis di CSP, jadi pakai skema saja
        if ($host === '' || str_contains($host, ':') || str_starts_with($host, '[')) {
            return ["{$skema}:", "{$socket}:"];
        }

        return ["{$skema}://{$host}{$port}", "{$socket}://{$host}{$port}"];
    }
}
