<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Patient extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        static::saved(function () {
            \App\Services\CacheManagerService::clearDashboardCache();
        });

        static::deleted(function () {
            \App\Services\CacheManagerService::clearDashboardCache();
        });
    }

    protected $fillable = [
        'name',
        'phone',
        'email',
        'date_of_birth',
        'gender',
        'notes',
    ];

    protected $casts = [
        'date_of_birth' => 'date:Y-m-d',
    ];

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class)->orderBy('date', 'desc')->orderBy('start_time', 'desc');
    }
}
