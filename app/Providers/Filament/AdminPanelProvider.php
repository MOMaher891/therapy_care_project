<?php

namespace App\Providers\Filament;

use App\Filament\Pages\DoctorProfile;
use App\Filament\Pages\FinancialReport;
use App\Filament\Pages\ManageCache;
use App\Filament\Widgets\AppointmentsChartWidget;
use App\Filament\Widgets\AppointmentsStatsOverview;
use App\Filament\Widgets\ClinicHeaderWidget;
use App\Filament\Widgets\LatestAppointmentsWidget;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\MenuItem;
use Filament\Navigation\NavigationGroup;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->brandName('عيادة ثيرابي كير للصحة النفسية')
            ->favicon('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="%23E07A5F"><path d="M12 2l2.6 6.3 6.8.5-5.2 4.4 1.6 6.7-5.8-3.6-5.8 3.6 1.6-6.7-5.2-4.4 6.8-.5L12 2z"/></svg>')
            ->font('Tajawal')
            ->colors([
                'primary' => Color::hex('#2E6B65'),
                'secondary' => Color::hex('#E07A5F'),
                'danger' => Color::Rose,
                'warning' => Color::Amber,
                'success' => Color::Emerald,
                'info' => Color::Sky,
                'gray' => Color::Slate,
            ])
            ->darkMode(true)
            ->sidebarCollapsibleOnDesktop()
            ->navigationGroups([
                NavigationGroup::make('إدارة المواعيد والجدول')->collapsed(),
                NavigationGroup::make('الإدارة المالية والأسعار')->collapsed(),
                NavigationGroup::make('إدارة المرضى')->collapsed(),
                NavigationGroup::make('الإدارة والصلاحيات')->collapsed(),
                NavigationGroup::make('إعدادات الحساب والعيادة')->collapsed(),
            ])
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn () => view('filament.custom-theme-styles')
            )
            ->renderHook(
                PanelsRenderHook::USER_MENU_BEFORE,
                fn () => view('filament.navbar-theme-toggle')
            )
            ->userMenuItems([
                MenuItem::make()
                    ->label('حسابي الشخصي')
                    ->url(fn (): string => \App\Filament\Pages\MyProfile::getUrl())
                    ->visible(fn (): bool => !(auth()->user()?->isDoctor() ?? false))
                    ->icon('heroicon-o-user'),
                MenuItem::make()
                    ->label('الملف الشخصي العام للطبيب')
                    ->url(fn (): string => DoctorProfile::getUrl())
                    ->visible(fn (): bool => auth()->user()?->hasPermission(\App\Models\User::PERM_DOCTOR_PROFILE_MANAGE) ?? false)
                    ->icon('heroicon-o-user-circle'),
                MenuItem::make()
                    ->label('التقرير المالي والإيرادات')
                    ->url(fn (): string => FinancialReport::getUrl())
                    ->visible(fn (): bool => auth()->user()?->hasPermission(\App\Models\User::PERM_FINANCIAL_REPORTS_VIEW) ?? false)
                    ->icon('heroicon-o-banknotes'),
                MenuItem::make()
                    ->label('إدارة الكاش والذاكرة')
                    ->url(fn (): string => ManageCache::getUrl())
                    ->visible(fn (): bool => auth()->user()?->hasPermission(\App\Models\User::PERM_CACHE_MANAGE) ?? false)
                    ->icon('heroicon-o-bolt'),
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
                \App\Filament\Pages\MyProfile::class,
                DoctorProfile::class,
                FinancialReport::class,
                ManageCache::class,
            ])
            ->widgets([
                ClinicHeaderWidget::class,
                AppointmentsStatsOverview::class,
                LatestAppointmentsWidget::class,
                AppointmentsChartWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
