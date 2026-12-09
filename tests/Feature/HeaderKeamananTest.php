<?php

namespace Tests\Feature;

use Tests\TestCase;

class HeaderKeamananTest extends TestCase
{
    public function test_halaman_membawa_header_keamanan(): void
    {
        $respons = $this->get(route('beranda'));

        $respons->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Permissions-Policy', 'camera=(self), microphone=(), geolocation=()')
            ->assertHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');

        $csp = (string) $respons->headers->get('Content-Security-Policy');
        $this->assertStringContainsString("default-src 'self'", $csp);
        $this->assertStringContainsString("img-src 'self' blob: data:", $csp);
        $this->assertStringContainsString("object-src 'none'", $csp);
        $this->assertStringContainsString("frame-ancestors 'self'", $csp);
    }

    public function test_api_dan_halaman_galat_juga_membawa_header_keamanan(): void
    {
        config(['acnelens.backend_api_url' => '']);

        $this->postJson('/api/predict')->assertStatus(503)->assertHeader('Content-Security-Policy');
        $this->get('/tidak-ada')->assertNotFound()->assertHeader('X-Frame-Options', 'SAMEORIGIN');
    }
}
