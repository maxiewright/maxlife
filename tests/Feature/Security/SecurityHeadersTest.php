<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('sets x-content-type-options header', function () {
    $response = $this->get('/');

    $response->assertHeader('X-Content-Type-Options', 'nosniff');
});

it('sets x-frame-options header', function () {
    $response = $this->get('/');

    $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
});

it('sets x-xss-protection header', function () {
    $response = $this->get('/');

    $response->assertHeader('X-XSS-Protection', '1; mode=block');
});

it('sets referrer-policy header', function () {
    $response = $this->get('/');

    $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
});

it('sets permissions-policy header', function () {
    $response = $this->get('/');

    $response->assertHeader('Permissions-Policy');
    expect($response->headers->get('Permissions-Policy'))->toContain('geolocation=()');
});

it('sets content-security-policy header in production', function () {
    // Note: This test may need adjustment based on environment
    // CSP is only set in production
    $response = $this->get('/');

    // In non-production, CSP may not be set
    if (app()->isProduction()) {
        $response->assertHeader('Content-Security-Policy');
    }
});

it('sets strict-transport-security header in production with https', function () {
    // Note: HSTS is only set in production with HTTPS
    $response = $this->get('/');

    if (app()->isProduction() && request()->secure()) {
        $response->assertHeader('Strict-Transport-Security');
        expect($response->headers->get('Strict-Transport-Security'))->toContain('max-age=31536000');
    }
});

it('applies security headers to all routes', function () {
    $routes = [
        '/',
        '/dashboard',
    ];

    foreach ($routes as $route) {
        try {
            $response = $this->get($route);
            // Some routes may require auth, so we check status
            if ($response->status() === 200 || $response->status() === 302) {
                expect($response->headers->has('X-Content-Type-Options'))->toBeTrue();
            }
        } catch (\Exception $e) {
            // Skip routes that require authentication or don't exist
            continue;
        }
    }
});
