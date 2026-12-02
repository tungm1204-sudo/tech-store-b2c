<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Middleware Bổ sung Security Headers theo chuẩn OWASP ZAP (Phụ trách: Điền & Tự)
 */
class SecurityHeadersMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $nonce = base64_encode(random_bytes(16));
        view()->share('cspNonce', $nonce);

        $response = $next($request);

        $response->headers->remove('X-Powered-By');
        if (function_exists('header_remove')) {
            @header_remove('X-Powered-By');
        }

        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-XSS-Protection', '1; mode=block');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=()');
        $response->headers->set('Cross-Origin-Opener-Policy', 'same-origin');
        $response->headers->set('Cross-Origin-Resource-Policy', 'same-origin');
        $response->headers->set(
            'Content-Security-Policy',
            "default-src 'self'; " .
            "img-src 'self' data: https://img.vietqr.io https://api.qrserver.com; " .
            "font-src 'self'; " .
            "style-src 'self' 'unsafe-inline'; " .
            "script-src 'self' 'nonce-{$nonce}'; " .
            "object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'self';"
        );

        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        if ($request->is('admin*', 'profile*', 'orders*', 'checkout*', 'warranties*', 'api/v1/stats', 'api/v1/orders/*')) {
            $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, private');
            $response->headers->set('Pragma', 'no-cache');
        }

        if ($response instanceof \Symfony\Component\HttpFoundation\RedirectResponse) {
            $response->setContent('');
        }

        return $response;
    }
}
