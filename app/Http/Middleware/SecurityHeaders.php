<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * Handle an incoming request.
     *
     * @return \Symfony\Component\HttpFoundation\Response|void
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = Response::make($next($request));

        // X-Content-Type-Options: Prevent MIME type sniffing
        $response->headers->set('X-Content-Type-Options', 'nosniff');

        // X-Frame-Options: Prevent clickjacking
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');

        // X-XSS-Protection: Enable XSS filter in older browsers
        $response->headers->set('X-XSS-Protection', '1; mode=block');

        // Referrer-Policy: Control referrer information
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

// Content-Security-Policy: Configured for Livewire compatibility
        // Livewire uses SSE and inline scripts, so we allow 'unsafe-eval' and 'unsafe-inline'
        // In production, you should customize this with your actual domains
        $response->headers->set('Content-Security-Policy', 
            "default-src 'self'; "
            . "script-src 'self' 'unsafe-inline' 'unsafe-eval' https:; "
            . "style-src 'self' 'unsafe-inline'; "
            . "img-src 'self' data: https:; "
            . "connect-src 'self' https:; "
            . "font-src 'self'; "
            . "frame-src 'none';"
        );

        // Permissions-Policy: Feature policies
        $response->headers->set('Permissions-Policy', 
            'camera=(), microphone=(), geolocation=(), payment=(), usb=()'
        );

        return $response;
    }
}