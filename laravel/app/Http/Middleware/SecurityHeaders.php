<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set(
            'Permissions-Policy',
            'accelerometer=(), camera=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()'
        );

        if (
            config('seo.hsts', false) &&
            $request->secure() &&
            ! app()->environment('local')
        ) {
            $maxAge = max(0, (int) config('seo.hsts_max_age', 31536000));
            $response->headers->set(
                'Strict-Transport-Security',
                'max-age='.$maxAge.'; includeSubDomains'
            );
        }

        return $response;
    }
}
