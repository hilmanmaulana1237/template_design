<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class CacheService
{
    /**
     * Default cache duration in minutes
     */
    const DEFAULT_TTL = 60; // 1 hour
    const SHORT_TTL = 15;   // 15 minutes
    const LONG_TTL = 1440;  // 24 hours

    /**
     * Cache tags for easy management
     */
    const TAG_TASKS = 'tasks';
    const TAG_USERS = 'users';
    const TAG_CATEGORIES = 'categories';

    /**
     * Remember data with automatic cache management
     * 
     * @param string $key Cache key
     * @param callable $callback Function to get data if not cached
     * @param int $ttl Time to live in minutes
     * @param array $tags Cache tags for grouping (only works with Redis/Memcached)
     * @return mixed
     */
    public static function remember(string $key, callable $callback, int $ttl = self::DEFAULT_TTL, array $tags = [])
    {
        // Add prefix to avoid collisions
        $key = 'app_' . $key;

        // Only use tags if cache driver supports it (Redis/Memcached)
        if (!empty($tags) && self::supportsTags()) {
            return Cache::tags($tags)->remember($key, now()->addMinutes($ttl), $callback);
        }

        return Cache::remember($key, now()->addMinutes($ttl), $callback);
    }

    /**
     * Get cached data
     */
    public static function get(string $key, $default = null)
    {
        $key = 'app_' . $key;
        return Cache::get($key, $default);
    }

    /**
     * Set cache data
     */
    public static function put(string $key, $value, int $ttl = self::DEFAULT_TTL, array $tags = [])
    {
        $key = 'app_' . $key;

        // Only use tags if cache driver supports it
        if (!empty($tags) && self::supportsTags()) {
            return Cache::tags($tags)->put($key, $value, now()->addMinutes($ttl));
        }

        return Cache::put($key, $value, now()->addMinutes($ttl));
    }

    /**
     * Forget specific cache key
     */
    public static function forget(string $key)
    {
        $key = 'app_' . $key;
        return Cache::forget($key);
    }

    /**
     * Clear cache by tags
     */
    public static function flushTags(array $tags)
    {
        // Only flush tags if cache driver supports it
        if (self::supportsTags()) {
            return Cache::tags($tags)->flush();
        }

        // For database cache, we can't use tags, so just return true
        return true;
    }

    /**
     * Check if current cache driver supports tagging
     */
    protected static function supportsTags(): bool
    {
        $driver = config('cache.default');
        $supportedDrivers = ['redis', 'memcached'];

        return in_array($driver, $supportedDrivers);
    }

    /**
     * Clear all task-related cache
     */
    public static function clearTaskCache()
    {
        return self::flushTags([self::TAG_TASKS]);
    }

    /**
     * Clear all user-related cache
     */
    public static function clearUserCache()
    {
        return self::flushTags([self::TAG_USERS]);
    }

    /**
     * Clear all category-related cache
     */
    public static function clearCategoryCache()
    {
        return self::flushTags([self::TAG_CATEGORIES]);
    }

    /**
     * Generate cache key for user-specific data
     */
    public static function userKey(int $userId, string $suffix): string
    {
        return "user_{$userId}_{$suffix}";
    }

    /**
     * Generate cache key for task-specific data
     */
    public static function taskKey(int $taskId, string $suffix = ''): string
    {
        return $suffix ? "task_{$taskId}_{$suffix}" : "task_{$taskId}";
    }

    /**
     * Automatic cache cleanup for old entries (called by scheduler)
     */
    public static function cleanup()
    {
        // Laravel automatically handles TTL expiration
        // This method can be used for custom cleanup logic if needed
        Log::info('Cache cleanup executed');
    }
}
