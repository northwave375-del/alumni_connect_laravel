<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class PerformanceHelper
{
    /**
     * Get cached data with fallback
     */
    public static function getCachedData(string $key, callable $callback, int $ttl = 300)
    {
        return Cache::remember($key, $ttl, $callback);
    }

    /**
     * Clear related cache keys
     */
    public static function clearRelatedCache(array $keys): void
    {
        foreach ($keys as $key) {
            Cache::forget($key);
        }
    }

    /**
     * Optimize query with select specific columns
     */
    public static function optimizeQuery($query, array $columns = [])
    {
        if (!empty($columns)) {
            return $query->select($columns);
        }
        return $query;
    }

    /**
     * Get database query execution time
     */
    public static function getQueryTime(callable $callback): array
    {
        $startTime = microtime(true);
        $startMemory = memory_get_usage();
        
        $result = $callback();
        
        $endTime = microtime(true);
        $endMemory = memory_get_usage();
        
        return [
            'result' => $result,
            'execution_time' => round(($endTime - $startTime) * 1000, 2), // in milliseconds
            'memory_usage' => round(($endMemory - $startMemory) / 1024, 2), // in KB
        ];
    }

    /**
     * Batch process large datasets
     */
    public static function batchProcess($query, int $chunkSize = 1000, callable $callback = null)
    {
        $results = [];
        
        $query->chunk($chunkSize, function ($items) use (&$results, $callback) {
            if ($callback) {
                $callback($items);
            }
            $results = array_merge($results, $items->toArray());
        });
        
        return $results;
    }

    /**
     * Get pagination with optimized query
     */
    public static function getPaginatedData($query, int $perPage = 15, array $columns = [])
    {
        if (!empty($columns)) {
            $query = $query->select($columns);
        }
        
        return $query->paginate($perPage);
    }

    /**
     * Cache expensive calculations
     */
    public static function cacheExpensiveCalculation(string $key, callable $calculation, int $ttl = 3600)
    {
        return Cache::remember($key, $ttl, $calculation);
    }

    /**
     * Warm up cache for frequently accessed data
     */
    public static function warmUpCache(): void
    {
        $cacheKeys = [
            'admin.dashboard.stats',
            'admin.dashboard.alumni_stats',
            'admin.dashboard.verification_stats',
            'admin.dashboard.recent_alumni',
        ];

        foreach ($cacheKeys as $key) {
            if (!Cache::has($key)) {
                // This will trigger the cache to be populated on next access
                Cache::get($key, function() { return null; });
            }
        }
    }
}
