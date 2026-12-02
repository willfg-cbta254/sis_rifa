<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HttpsEnforcer
{
    /**
     * Handle an incoming request.
     *
     * @return \Symfony\Component\HttpFoundation\Response|void
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Only enforce HTTPS in production (not local development)
        if ($request->secure() || app()->environment(['local', 'development'])) {
            return $next($request);
        }

        // If the request is not HTTPS, redirect to the HTTPS version
        if (! $request->secure()) {
            $request->setSchema('https');
            $response = $next($request);
            
            // Add HSTS header for future requests
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains; preload');
            
            return $response;
        }

        // If already HTTPS, add HSTS header
        $response = $next($request);
        $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains; preload');
        
        return $response;
    }
}