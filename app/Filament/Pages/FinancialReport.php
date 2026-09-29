<?php

namespace App\Filament\Pages;

use App\Models\Appointment;
use App\Models\SessionPlan;
use App\Models\User;
use Carbon\Carbon;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Database\Eloquent\Builder;

class FinancialReport extends Page
{
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-banknotes';

    protected static ?string $navigationLabel = 'التقرير المالي والإيرادات';

    protected static ?string $title = 'التقرير المالي وتحصيل الإيرادات (Financial Report)';

    protected static string | \UnitEnum | null $navigationGroup = 'الإدارة المالية والأسعار';

    protected static ?int $navigationSort = 1;

    public static function canAccess(): bool
    {
        return auth()->user()?->hasPermission(User::PERM_FINANCIAL_REPORTS_VIEW) ?? false;
    }

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()?->hasPermission(User::PERM_FINANCIAL_REPORTS_VIEW) ?? false;
    }

    protected string $view = 'filament.pages.financial-report';

    public string $periodPreset = 'this_month';
    public ?string $startDate = null;
    public ?string $endDate = null;
    public string $paymentStatus = 'all'; // all, paid, unpaid
    public string $paymentMethod = 'all'; // all, cash, vodafone_cash, card
    public string $planFilter = 'all';

    public function mount(): void
    {
        $this->applyPreset('this_month');
    }

    public function updatedPeriodPreset($value): void
    {
        $this->applyPreset($value);
    }

    public function applyPreset(string $preset): void
    {
        $this->periodPreset = $preset;

        switch ($preset) {
            case 'today':
                $this->startDate = today()->format('Y-m-d');
                $this->endDate = today()->format('Y-m-d');
                break;
            case 'yesterday':
                $this->startDate = today()->subDay()->format('Y-m-d');
                $this->endDate = today()->subDay()->format('Y-m-d');
                break;
            case 'this_week':
                $this->startDate = today()->startOfWeek()->format('Y-m-d');
                $this->endDate = today()->endOfWeek()->format('Y-m-d');
                break;
            case 'this_month':
                $this->startDate = today()->startOfMonth()->format('Y-m-d');
                $this->endDate = today()->endOfMonth()->format('Y-m-d');
                break;
            case 'last_month':
                $this->startDate = today()->subMonth()->startOfMonth()->format('Y-m-d');
                $this->endDate = today()->subMonth()->endOfMonth()->format('Y-m-d');
                break;
            case 'this_year':
                $this->startDate = today()->startOfYear()->format('Y-m-d');
                $this->endDate = today()->endOfYear()->format('Y-m-d');
                break;
            case 'all_time':
                $this->startDate = '2020-01-01';
                $this->endDate = today()->addYear()->format('Y-m-d');
                break;
            case 'custom':
                if (!$this->startDate) {
                    $this->startDate = today()->startOfMonth()->format('Y-m-d');
                }
                if (!$this->endDate) {
                    $this->endDate = today()->format('Y-m-d');
                }
                break;
        }
    }

    protected function getFilteredQuery(): Builder
    {
        return Appointment::query()
            ->with(['patient', 'sessionPlan'])
            ->when($this->startDate, fn ($q) => $q->whereDate('date', '>=', $this->startDate))
            ->when($this->endDate, fn ($q) => $q->whereDate('date', '<=', $this->endDate))
            ->when($this->paymentStatus !== 'all', fn ($q) => $q->where('payment_status', $this->paymentStatus))
            ->when($this->paymentMethod !== 'all', fn ($q) => $q->where('payment_method', $this->paymentMethod))
            ->when($this->planFilter !== 'all', fn ($q) => $q->where('session_plan_id', $this->planFilter));
    }

    public function markAsPaid(int $appointmentId, string $method = 'cash'): void
    {
        $appointment = Appointment::find($appointmentId);
        if ($appointment) {
            $appointment->update([
                'payment_status' => Appointment::PAYMENT_STATUS_PAID,
                'payment_method' => $method,
            ]);

            Notification::make()
                ->title('تم تسجيل السداد بنجاح')
                ->body("تم تحصيل مبلغ " . number_format($appointment->amount ?? 0, 2) . " ج.م للمريض {$appointment->patient?->name}")
                ->success()
                ->send();
        }
    }

    public function getReportDataProperty(): array
    {
        $query = $this->getFilteredQuery();
        $appointments = (clone $query)->orderBy('date', 'desc')->orderBy('start_time', 'desc')->get();

        $totalAppointments = $appointments->count();
        $paidAppointments = $appointments->where('payment_status', Appointment::PAYMENT_STATUS_PAID);
        $unpaidAppointments = $appointments->where('payment_status', Appointment::PAYMENT_STATUS_UNPAID);

        $totalRevenue = (float) $paidAppointments->sum('amount');
        $unpaidRevenue = (float) $unpaidAppointments->sum('amount');
        $totalExpectedRevenue = $totalRevenue + $unpaidRevenue;

        $collectionRate = $totalExpectedRevenue > 0 
            ? round(($totalRevenue / $totalExpectedRevenue) * 100, 1) 
            : 0;

        $averageSessionPrice = $paidAppointments->count() > 0 
            ? round($totalRevenue / $paidAppointments->count(), 2) 
            : 0;

        // Payment Methods Breakdown
        $cashAmount = (float) $paidAppointments->where('payment_method', Appointment::PAYMENT_METHOD_CASH)->sum('amount');
        $cashCount = $paidAppointments->where('payment_method', Appointment::PAYMENT_METHOD_CASH)->count();

        $vodafoneAmount = (float) $paidAppointments->where('payment_method', Appointment::PAYMENT_METHOD_VODAFONE_CASH)->sum('amount');
        $vodafoneCount = $paidAppointments->where('payment_method', Appointment::PAYMENT_METHOD_VODAFONE_CASH)->count();

        $cardAmount = (float) $paidAppointments->where('payment_method', Appointment::PAYMENT_METHOD_CARD)->sum('amount');
        $cardCount = $paidAppointments->where('payment_method', Appointment::PAYMENT_METHOD_CARD)->count();

        $otherAmount = (float) $paidAppointments->whereNotIn('payment_method', [
            Appointment::PAYMENT_METHOD_CASH,
            Appointment::PAYMENT_METHOD_VODAFONE_CASH,
            Appointment::PAYMENT_METHOD_CARD,
        ])->sum('amount');
        $otherCount = $paidAppointments->whereNotIn('payment_method', [
            Appointment::PAYMENT_METHOD_CASH,
            Appointment::PAYMENT_METHOD_VODAFONE_CASH,
            Appointment::PAYMENT_METHOD_CARD,
        ])->count();

        // Revenue by Session Plan Breakdown
        $plansBreakdown = [];
        $plans = SessionPlan::all();
        foreach ($plans as $plan) {
            $planPaid = $paidAppointments->where('session_plan_id', $plan->id);
            $planSum = (float) $planPaid->sum('amount');
            $planCount = $planPaid->count();

            if ($planCount > 0 || $planSum > 0) {
                $plansBreakdown[] = [
                    'name' => $plan->name,
                    'count' => $planCount,
                    'amount' => $planSum,
                    'percentage' => $totalRevenue > 0 ? round(($planSum / $totalRevenue) * 100, 1) : 0,
                ];
            }
        }

        // Custom / Unassigned sessions
        $customPaid = $paidAppointments->whereNull('session_plan_id');
        if ($customPaid->count() > 0) {
            $customSum = (float) $customPaid->sum('amount');
            $plansBreakdown[] = [
                'name' => 'جلسات مخصصة بدون باقة',
                'count' => $customPaid->count(),
                'amount' => $customSum,
                'percentage' => $totalRevenue > 0 ? round(($customSum / $totalRevenue) * 100, 1) : 0,
            ];
        }

        // Daily Trend: Group by dates that have appointments, or 7 days if <= 7 days
        $dailyTrend = [];
        $start = Carbon::parse($this->startDate);
        $end = Carbon::parse($this->endDate);
        $diffDays = $start->diffInDays($end);

        if ($diffDays <= 7) {
            // Show all days in the week
            for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
                $dateStr = $date->format('Y-m-d');
                $dayAppointments = $paidAppointments->filter(fn ($item) => Carbon::parse($item->date)->format('Y-m-d') === $dateStr);
                $dailyTrend[] = [
                    'date' => $dateStr,
                    'label' => $date->locale('ar')->translatedFormat('D d/m'),
                    'amount' => (float) $dayAppointments->sum('amount'),
                    'count' => $dayAppointments->count(),
                ];
            }
        } else {
            // Group by actual appointment dates to prevent cramming
            $datesWithData = $paidAppointments->pluck('date')->map(fn ($d) => Carbon::parse($d)->format('Y-m-d'))->unique()->sort();
            
            foreach ($datesWithData as $dateStr) {
                $dObj = Carbon::parse($dateStr);
                $dayAppointments = $paidAppointments->filter(fn ($item) => Carbon::parse($item->date)->format('Y-m-d') === $dateStr);
                $dailyTrend[] = [
                    'date' => $dateStr,
                    'label' => $dObj->locale('ar')->translatedFormat('D d/m'),
                    'amount' => (float) $dayAppointments->sum('amount'),
                    'count' => $dayAppointments->count(),
                ];
            }
        }

        $maxDailyAmount = count($dailyTrend) > 0 ? max(array_column($dailyTrend, 'amount')) : 0;
        if ($maxDailyAmount == 0) $maxDailyAmount = 1;

        return [
            'appointments' => $appointments,
            'totalAppointments' => $totalAppointments,
            'paidCount' => $paidAppointments->count(),
            'unpaidCount' => $unpaidAppointments->count(),
            'totalRevenue' => $totalRevenue,
            'unpaidRevenue' => $unpaidRevenue,
            'totalExpectedRevenue' => $totalExpectedRevenue,
            'collectionRate' => $collectionRate,
            'averageSessionPrice' => $averageSessionPrice,
            'paymentMethods' => [
                'cash' => ['amount' => $cashAmount, 'count' => $cashCount, 'percentage' => $totalRevenue > 0 ? round(($cashAmount / $totalRevenue) * 100, 1) : 0],
                'vodafone' => ['amount' => $vodafoneAmount, 'count' => $vodafoneCount, 'percentage' => $totalRevenue > 0 ? round(($vodafoneAmount / $totalRevenue) * 100, 1) : 0],
                'card' => ['amount' => $cardAmount, 'count' => $cardCount, 'percentage' => $totalRevenue > 0 ? round(($cardAmount / $totalRevenue) * 100, 1) : 0],
                'other' => ['amount' => $otherAmount, 'count' => $otherCount, 'percentage' => $totalRevenue > 0 ? round(($otherAmount / $totalRevenue) * 100, 1) : 0],
            ],
            'plansBreakdown' => $plansBreakdown,
            'dailyTrend' => $dailyTrend,
            'maxDailyAmount' => $maxDailyAmount,
            'availablePlans' => SessionPlan::orderBy('sort_order')->get(),
        ];
    }
}
