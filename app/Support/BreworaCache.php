<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;

class BreworaCache
{
    public const CATEGORIES_KEY = 'brewora.categories.all';

    public const DASHBOARD_STATS_KEY = 'brewora.dashboard.stats';

    public const DASHBOARD_LOW_STOCK_KEY = 'brewora.dashboard.low_stock';

    public const DASHBOARD_INVENTORY_SUMMARY_KEY = 'brewora.dashboard.inventory_summary';

    public const DASHBOARD_RECENT_ACTIVITIES_KEY = 'brewora.dashboard.recent_activities';

    public const TTL_SECONDS = 600;

    public static function forgetCategories(): void
    {
        Cache::forget(self::CATEGORIES_KEY);
    }

    public static function forgetDashboard(): void
    {
        Cache::forget(self::DASHBOARD_STATS_KEY);
        Cache::forget(self::DASHBOARD_LOW_STOCK_KEY);
        Cache::forget(self::DASHBOARD_INVENTORY_SUMMARY_KEY);
        Cache::forget(self::DASHBOARD_RECENT_ACTIVITIES_KEY);
    }

    public static function forgetAll(): void
    {
        self::forgetCategories();
        self::forgetDashboard();
    }
}
