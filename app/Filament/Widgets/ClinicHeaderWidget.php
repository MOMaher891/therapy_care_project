<?php

namespace App\Filament\Widgets;

use App\Models\Appointment;
use Carbon\Carbon;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Auth;

class ClinicHeaderWidget extends Widget
{
    protected static ?int $sort = 0;

    protected int | string | array $columnSpan = 'full';

    protected string $view = 'filament.widgets.clinic-header-widget';

    public function getGreeting(): string
    {
        $hour = Carbon::now('Africa/Cairo')->hour;
        if ($hour < 12) {
            return 'صباح الخير والسكينة 🌅';
        } elseif ($hour < 17) {
            return 'مساء الخير والإنتاجية 🌿';
        } else {
            return 'مساء النور والراحة 🌙';
        }
    }

    public function getDoctorName(): string
    {
        return Auth::user()?->name ?? 'طبيب العيادة';
    }

    public function getDoctorTitle(): string
    {
        return Auth::user()?->title ?? 'استشاري الطب النفسي وعلاج الإدمان';
    }

    public function getTodayAppointmentsCount(): int
    {
        return Appointment::whereDate('date', today())->count();
    }

    public function getPendingCount(): int
    {
        return Appointment::where('status', Appointment::STATUS_PENDING)->count();
    }

    public function getConfirmedCount(): int
    {
        return Appointment::where('status', Appointment::STATUS_CONFIRMED)
            ->whereDate('date', today())
            ->count();
    }
}
