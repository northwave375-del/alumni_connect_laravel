<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class OptimizePerformance
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Start performance monitoring
        $startTime = microtime(true);
        
        $response = $next($request);
        
        // Add performance headers
        $endTime = microtime(true);
        $executionTime = round(($endTime - $startTime) * 1000, 2);
        
        $response->headers->set('X-Response-Time', $executionTime . 'ms');
        
        // Add caching headers for static content
        if ($request->is('admin/*') && $request->method() === 'GET') {
            $response->headers->set('Cache-Control', 'public, max-age=300'); // 5 minutes
            $response->headers->set('Expires', gmdate('D, d M Y H:i:s', time() + 300) . ' GMT');
        }
        
        // Add compression hint
        $response->headers->set('Vary', 'Accept-Encoding');
        
        // Add prefetch hints for important resources
        if ($request->is('admin/dashboard')) {
            $response->headers->set('Link', '</admin/alumni-payments>; rel=prefetch, </admin/alumni-payments/dashboard>; rel=prefetch');
        }
        
        return $response;
    }
}
