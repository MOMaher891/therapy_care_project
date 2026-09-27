<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DoctorAvailability extends Model
{
    use HasFactory;

    protected $fillable = [
        'day_of_week',
        'start_time',
        'end_time',
        'session_duration_minutes',
        'break_duration_minutes',
        'is_active',
    ];

    protected $casts = [
        'day_of_week' => 'integer',
        'session_duration_minutes' => 'integer',
        'break_duration_minutes' => 'integer',
        'is_active' => 'boolean',
    ];

    public static function getDayNames(): array
    {
        return [
            0 => 'الأحد (Sunday)',
            1 => 'الإثنين (Monday)',
            2 => 'الثلاثاء (Tuesday)',
            3 => 'الأربعاء (Wednesday)',
            4 => 'الخميس (Thursday)',
            5 => 'الجمعة (Friday)',
            6 => 'السبت (Saturday)',
        ];
    }

    public function getDayNameAttribute(): string
    {
        return self::getDayNames()[$this->day_of_week] ?? (string) $this->day_of_week;
    }
}
