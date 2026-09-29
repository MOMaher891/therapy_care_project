<?php

namespace App\Filament\Pages;

use App\Models\User;
use App\Services\CacheManagerService;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Log;

class ManageCache extends Page
{
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-bolt';

    protected static ?string $navigationLabel = 'إدارة الذاكرة المؤقتة (الكاش)';

    protected static ?string $title = 'إدارة الذاكرة والتسريع (Cache Management)';

    protected static string | \UnitEnum | null $navigationGroup = 'إعدادات الحساب والعيادة';

    protected static ?int $navigationSort = 100;

    public static function canAccess(): bool
    {
        return auth()->user()?->hasPermission(User::PERM_CACHE_MANAGE) ?? false;
    }

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()?->hasPermission(User::PERM_CACHE_MANAGE) ?? false;
    }

    protected string $view = 'filament.pages.manage-cache';

    public bool $dataCacheEnabled = true;

    public function mount(): void
    {
        $this->dataCacheEnabled = CacheManagerService::isDataCacheEnabled();
    }

    public function toggleDataCache(): void
    {
        $this->dataCacheEnabled = !$this->dataCacheEnabled;
        CacheManagerService::setDataCacheEnabled($this->dataCacheEnabled);

        if ($this->dataCacheEnabled) {
            Notification::make()
                ->title('تم تفعيل كاش البيانات بنجاح ⚡')
                ->body('سيتم الآن حفظ نتائج الاستعلامات والإحصائيات مؤقتاً لتسريع استجابة النظام.')
                ->success()
                ->send();
        } else {
            Notification::make()
                ->title('تم إيقاف كاش البيانات 🛑')
                ->body('تم تعطيل التخزين المؤقت للاستعلامات وتفريغ الذاكرة فوراً لتعمل المزامنة المباشرة.')
                ->warning()
                ->send();
        }
    }

    public function optimizeAll(): void
    {
        try {
            CacheManagerService::optimizeAll();
            $this->dataCacheEnabled = true;

            Notification::make()
                ->title('تم تسريع وتفعيل كل أنواع الكاش بنجاح 🚀')
                ->body('تم عمل كاش للإعدادات، الروابط، القوالب، والأيقونات بنجاح. موقعك يعمل الآن بأقصى سرعة!')
                ->success()
                ->send();
        } catch (\Throwable $e) {
            Log::error('Cache optimizeAll error: ' . $e->getMessage());
            Notification::make()
                ->title('حدث خطأ أثناء التفعيل')
                ->body($e->getMessage())
                ->danger()
                ->send();
        }
    }

    public function clearAll(): void
    {
        try {
            CacheManagerService::clearAll();

            Notification::make()
                ->title('تم مسح وإفراغ جميع ملفات الكاش 🧹')
                ->body('تم تفريغ كافة الذاكرات المؤقتة بنجاح، وتحديث كافة إعدادات وروابط وقوالب النظام.')
                ->info()
                ->send();
        } catch (\Throwable $e) {
            Log::error('Cache clearAll error: ' . $e->getMessage());
            Notification::make()
                ->title('حدث خطأ أثناء مسح الكاش')
                ->body($e->getMessage())
                ->danger()
                ->send();
        }
    }

    public function cacheConfig(): void
    {
        try {
            CacheManagerService::cacheConfig();
            Notification::make()
                ->title('تم كاش الإعدادات (Config Cached) ⚙️')
                ->body('تم دمج ملفات الإعدادات وتسريع تحميلها.')
                ->success()
                ->send();
        } catch (\Throwable $e) {
            Notification::make()->title('خطأ في كاش الإعدادات')->body($e->getMessage())->danger()->send();
        }
    }

    public function clearConfig(): void
    {
        try {
            CacheManagerService::clearConfig();
            Notification::make()
                ->title('تم تفريغ كاش الإعدادات 🗑️')
                ->body('تم إفراغ كاش الإعدادات لقراءة القيم الجديدة من ملف .env مباشرة.')
                ->info()
                ->send();
        } catch (\Throwable $e) {
            Notification::make()->title('خطأ')->body($e->getMessage())->danger()->send();
        }
    }

    public function cacheRoutes(): void
    {
        try {
            CacheManagerService::cacheRoutes();
            Notification::make()
                ->title('تم كاش الروابط (Routes Cached) 🗺️')
                ->body('تم تخزين مسارات التطبيق لتسريع توجيه الصفحات.')
                ->success()
                ->send();
        } catch (\Throwable $e) {
            Notification::make()->title('خطأ في كاش المسارات')->body($e->getMessage())->danger()->send();
        }
    }

    public function clearRoutes(): void
    {
        try {
            CacheManagerService::clearRoutes();
            Notification::make()
                ->title('تم تفريغ كاش الروابط 🗑️')
                ->body('تم تفريغ كاش المسارات والروابط بنجاح.')
                ->info()
                ->send();
        } catch (\Throwable $e) {
            Notification::make()->title('خطأ')->body($e->getMessage())->danger()->send();
        }
    }

    public function cacheViews(): void
    {
        try {
            CacheManagerService::cacheViews();
            Notification::make()
                ->title('تم تجميع قوالب الواجهات (Views Cached) 📄')
                ->body('تمت معالجة قوالب Blade وتجهيزها مسبقاً.')
                ->success()
                ->send();
        } catch (\Throwable $e) {
            Notification::make()->title('خطأ في كاش الواجهات')->body($e->getMessage())->danger()->send();
        }
    }

    public function clearViews(): void
    {
        try {
            CacheManagerService::clearViews();
            Notification::make()
                ->title('تم مسح كاش قوالب الواجهات 🗑️')
                ->body('تم مسح القوالب المعالجة مسبقاً لإعادة بنائها فورياً.')
                ->info()
                ->send();
        } catch (\Throwable $e) {
            Notification::make()->title('خطأ')->body($e->getMessage())->danger()->send();
        }
    }

    public function cacheIcons(): void
    {
        try {
            CacheManagerService::cacheIcons();
            Notification::make()
                ->title('تم كاش الأيقونات (Icons Cached) 🎨')
                ->body('تم تسريع تحميل مكتبة أيقونات Filament و Blade.')
                ->success()
                ->send();
        } catch (\Throwable $e) {
            Notification::make()->title('خطأ في كاش الأيقونات')->body($e->getMessage())->danger()->send();
        }
    }

    public function clearIcons(): void
    {
        try {
            CacheManagerService::clearIcons();
            Notification::make()
                ->title('تم مسح كاش الأيقونات 🗑️')
                ->body('تم تفريغ كاش ملفات الأيقونات.')
                ->info()
                ->send();
        } catch (\Throwable $e) {
            Notification::make()->title('خطأ')->body($e->getMessage())->danger()->send();
        }
    }

    public function flushAppData(): void
    {
        try {
            CacheManagerService::flushAppData();
            Notification::make()
                ->title('تم تفريغ كاش بيانات واستعلامات التطبيق 📦')
                ->body('تم مسح جميع البيانات المخزنة مؤقتاً في الذاكرة بنجاح.')
                ->success()
                ->send();
        } catch (\Throwable $e) {
            Notification::make()->title('خطأ في تفريغ البيانات')->body($e->getMessage())->danger()->send();
        }
    }

    public function getStatusProperty(): array
    {
        return [
            'is_config_cached' => CacheManagerService::isConfigCached(),
            'is_routes_cached' => CacheManagerService::isRoutesCached(),
            'is_events_cached' => CacheManagerService::isEventsCached(),
            'is_icons_cached' => CacheManagerService::isIconsCached(),
            'views_count' => CacheManagerService::getViewsCount(),
            'cache_size' => CacheManagerService::getCacheSize(),
            'views_size' => CacheManagerService::getViewsSize(),
            'cache_driver' => config('cache.default', 'file'),
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
        ];
    }
}
