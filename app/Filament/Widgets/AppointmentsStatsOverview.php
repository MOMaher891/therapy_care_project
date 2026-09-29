<?php

namespace App\Filament\Widgets;

use App\Models\Appointment;
use App\Models\Patient;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AppointmentsStatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $data = \App\Services\CacheManagerService::remember('dashboard_stats_overview', 3600, function () {
            return [
                'todayAppointments' => Appointment::whereDate('date', today())->count(),
                'pendingAppointments' => Appointment::where('status', Appointment::STATUS_PENDING)->count(),
                'confirmedAppointments' => Appointment::where('status', Appointment::STATUS_CONFIRMED)->count(),
                'completedAppointments' => Appointment::where('status', Appointment::STATUS_COMPLETED)->count(),
                'totalPatients' => Patient::count(),
                'totalRevenue' => (float) Appointment::where('payment_status', Appointment::PAYMENT_STATUS_PAID)->sum('amount'),
            ];
        });

        $todayAppointments = $data['todayAppointments'];
        $pendingAppointments = $data['pendingAppointments'];
        $confirmedAppointments = $data['confirmedAppointments'];
        $completedAppointments = $data['completedAppointments'];
        $totalPatients = $data['totalPatients'];
        $totalRevenue = $data['totalRevenue'];

        $stats = [
            Stat::make('حجوزات اليوم', $todayAppointments)
                ->description('إجمالي مواعيد اليوم')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->chart([2, 4, 3, 5, 7, 4, max(1, $todayAppointments)])
                ->color('primary'),

            Stat::make('حجوزات معلقة (بانتظار التأكيد)', $pendingAppointments)
                ->description($pendingAppointments > 0 ? 'تتطلب مراجعة وتأكيد' : 'لا توجد طلبات معلقة')
                ->descriptionIcon('heroicon-m-clock')
                ->chart([1, 2, 1, 3, 2, max(0, $pendingAppointments)])
                ->color($pendingAppointments > 0 ? 'warning' : 'success'),

            Stat::make('حجوزات مؤكدة', $confirmedAppointments)
                ->description('جاهزة للاستقبال')
                ->descriptionIcon('heroicon-m-check-badge')
                ->chart([3, 5, 4, 6, 8, max(1, $confirmedAppointments)])
                ->color('info'),

            Stat::make('إجمالي المرضى', $totalPatients)
                ->description('سجلات المرضى بالعيادة')
                ->descriptionIcon('heroicon-m-user-group')
                ->chart([5, 8, 12, 15, 18, max(1, $totalPatients)])
                ->color('gray'),
        ];

        if (auth()->user()?->hasPermission(\App\Models\User::PERM_FINANCIAL_REPORTS_VIEW)) {
            $stats[] = Stat::make('إجمالي المتحصلات', number_format($totalRevenue, 2) . ' ج.م')
                ->description('المدفوعات المحصلة للجلسات')
                ->descriptionIcon('heroicon-m-banknotes')
                ->chart([500, 1000, 1500, 1200, 2500, max(500, (int)$totalRevenue)])
                ->color('success');
        }

        return $stats;
    }
}
