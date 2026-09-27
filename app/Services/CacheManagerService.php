<?php

namespace App\Services;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;

class CacheManagerService
{
    protected static string $settingsPath = 'framework/cache_settings.json';

    /**
     * Check if dynamic query/data caching is enabled in the app.
     */
    public static function isDataCacheEnabled(): bool
    {
        $path = storage_path(self::$settingsPath);
        if (File::exists($path)) {
            $data = json_decode(File::get($path), true);
            return (bool) ($data['enabled'] ?? true);
        }
        return true;
    }

    /**
     * Set dynamic data caching enabled/disabled.
     */
    public static function setDataCacheEnabled(bool $enabled): void
    {
        $path = storage_path(self::$settingsPath);
        $data = ['enabled' => $enabled, 'updated_at' => now()->toIso8601String()];
        File::put($path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        
        if (!$enabled) {
            Cache::flush();
        }
    }

    /**
     * Cache remember wrapper respecting the global toggle.
     */
    public static function remember(string $key, int $ttlSeconds, \Closure $callback): mixed
    {
        if (!self::isDataCacheEnabled()) {
            return $callback();
        }

        return Cache::remember($key, $ttlSeconds, $callback);
    }

    /**
     * Forget one or more cache keys.
     */
    public static function forget(string|array $keys): void
    {
        foreach ((array) $keys as $key) {
            Cache::forget($key);
        }
    }

    /**
     * Clear all widgets and stats cache.
     */
    public static function clearDashboardCache(): void
    {
        self::forget([
            'dashboard_stats_overview',
            'dashboard_appointments_chart',
            'dashboard_latest_appointments',
            'clinic_header_info',
        ]);
    }

    /**
     * Check if configuration is cached.
     */
    public static function isConfigCached(): bool
    {
        return app()->configurationIsCached();
    }

    /**
     * Check if routes are cached.
     */
    public static function isRoutesCached(): bool
    {
        return app()->routesAreCached();
    }

    /**
     * Check if events are cached.
     */
    public static function isEventsCached(): bool
    {
        return app()->eventsAreCached();
    }

    /**
     * Check if Blade icons are cached.
     */
    public static function isIconsCached(): bool
    {
        return File::exists(base_path('bootstrap/cache/blade-icons.php'));
    }

    /**
     * Check if views are compiled.
     */
    public static function getViewsCount(): int
    {
        $viewsPath = storage_path('framework/views');
        if (!File::exists($viewsPath)) {
            return 0;
        }
        return count(File::glob($viewsPath . '/*.php'));
    }

    /**
     * Get folder size formatted in KB/MB.
     */
    public static function getFolderSizeFormatted(string $path): string
    {
        if (!File::exists($path)) {
            return '0 KB';
        }

        $bytes = 0;
        foreach (File::allFiles($path) as $file) {
            $bytes += $file->getSize();
        }

        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        }

        return $bytes . ' B';
    }

    /**
     * Get storage cache size.
     */
    public static function getCacheSize(): string
    {
        return self::getFolderSizeFormatted(storage_path('framework/cache/data'));
    }

    /**
     * Get compiled views size.
     */
    public static function getViewsSize(): string
    {
        return self::getFolderSizeFormatted(storage_path('framework/views'));
    }

    /**
     * Optimize all: config, routes, views, icons.
     */
    public static function optimizeAll(): void
    {
        self::setDataCacheEnabled(true);
        Artisan::call('optimize');
        try {
            Artisan::call('view:cache');
        } catch (\Throwable $e) {}
        try {
            Artisan::call('icons:cache');
        } catch (\Throwable $e) {}
    }

    /**
     * Clear all cache: optimize:clear, cache:flush.
     */
    public static function clearAll(): void
    {
        Artisan::call('optimize:clear');
        Cache::flush();
    }

    /**
     * Cache Config.
     */
    public static function cacheConfig(): void
    {
        Artisan::call('config:cache');
    }

    /**
     * Clear Config.
     */
    public static function clearConfig(): void
    {
        Artisan::call('config:clear');
    }

    /**
     * Cache Routes.
     */
    public static function cacheRoutes(): void
    {
        Artisan::call('route:cache');
    }

    /**
     * Clear Routes.
     */
    public static function clearRoutes(): void
    {
        Artisan::call('route:clear');
    }

    /**
     * Cache Views.
     */
    public static function cacheViews(): void
    {
        Artisan::call('view:cache');
    }

    /**
     * Clear Views.
     */
    public static function clearViews(): void
    {
        Artisan::call('view:clear');
    }

    /**
     * Cache Icons.
     */
    public static function cacheIcons(): void
    {
        Artisan::call('icons:cache');
    }

    /**
     * Clear Icons.
     */
    public static function clearIcons(): void
    {
        Artisan::call('icons:clear');
    }

    /**
     * Flush Application Cache.
     */
    public static function flushAppData(): void
    {
        Cache::flush();
    }
}
