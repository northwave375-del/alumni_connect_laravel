<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;
use App\Services\SidebarService;

class ClearCacheMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Clear specific cache keys when data is modified
        if ($request->isMethod('POST') || $request->isMethod('PUT') || $request->isMethod('PATCH') || $request->isMethod('DELETE')) {
            $this->clearRelevantCache($request);
        }

        return $response;
    }

    /**
     * Clear cache based on the request route
     */
    private function clearRelevantCache(Request $request): void
    {
        $route = $request->route()->getName();

        // Clear dashboard cache when alumni data changes
        if (str_contains($route, 'alumni')) {
            Cache::forget('admin.dashboard.stats');
            Cache::forget('admin.dashboard.alumni_stats');
            Cache::forget('admin.dashboard.verification_stats');
            Cache::forget('admin.dashboard.recent_alumni');
            
            // Clear sidebar cache
            SidebarService::clearCache();
        }

        // Clear payment cache when payment data changes
        if (str_contains($route, 'payment')) {
            Cache::forget('alumni_payments.dashboard.stats');
            Cache::forget('alumni_payments.dashboard.recent');
            Cache::forget('alumni_payments.dashboard.monthly_' . now()->year);
            
            // Clear paginated cache
            $this->clearPaginatedCache('alumni_payments_index_');
            
            // Clear sidebar cache
            SidebarService::clearCache();
        }

        // Clear content cache when berita, lowongan, forum, or galeri changes
        if (str_contains($route, 'berita') || str_contains($route, 'lowongan') || 
            str_contains($route, 'forum') || str_contains($route, 'galeri')) {
            Cache::forget('admin.dashboard.stats');
        }
    }

    /**
     * Clear paginated cache by pattern
     */
    private function clearPaginatedCache(string $pattern): void
    {
        // This is a simplified approach - in production you might want to use Redis with pattern matching
        $keys = [
            'alumni_payments_index_' . md5(serialize([])),
            'alumni_payments_index_' . md5(serialize(['status' => 'Paid'])),
            'alumni_payments_index_' . md5(serialize(['status' => 'Pending'])),
            'alumni_payments_index_' . md5(serialize(['status' => 'Cancelled'])),
        ];

        foreach ($keys as $key) {
            Cache::forget($key);
        }
    }
}