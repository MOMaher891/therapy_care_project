<?php

namespace App\Filament\Widgets;

use App\Models\Appointment;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;

class AppointmentsChartWidget extends ChartWidget
{
    protected static ?int $sort = 3;

    protected ?string $heading = 'إحصائية الحجوزات خلال الأيام القادمة';

    protected ?string $maxHeight = '260px';

    protected function getData(): array
    {
        return \App\Services\CacheManagerService::remember('dashboard_appointments_chart', 3600, function () {
            $labels = [];
            $data = [];

            // Last 3 days to Next 4 days
            for ($i = -3; $i <= 4; $i++) {
                $date = Carbon::today()->addDays($i);
                $labels[] = $date->locale('ar')->translatedFormat('D d/m');
                $data[] = Appointment::whereDate('date', $date->format('Y-m-d'))->count();
            }

            return [
                'datasets' => [
                    [
                        'label' => 'عدد الحجوزات',
                        'data' => $data,
                        'backgroundColor' => 'rgba(59, 122, 117, 0.2)',
                        'borderColor' => '#3B7A75',
                        'fill' => 'start',
                        'tension' => 0.4,
                    ],
                ],
                'labels' => $labels,
            ];
        });
    }

    protected function getType(): string
    {
        return 'line';
    }
}
