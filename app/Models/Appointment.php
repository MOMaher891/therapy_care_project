<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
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

    const STATUS_PENDING = 'pending';
    const STATUS_CONFIRMED = 'confirmed';
    const STATUS_COMPLETED = 'completed';
    const STATUS_CANCELLED = 'cancelled';
    const STATUS_REJECTED = 'rejected';

    const PAYMENT_STATUS_UNPAID = 'unpaid';
    const PAYMENT_STATUS_PAID = 'paid';

    const PAYMENT_METHOD_CASH = 'cash';
    const PAYMENT_METHOD_VODAFONE_CASH = 'vodafone_cash';
    const PAYMENT_METHOD_CARD = 'card';

    protected $fillable = [
        'patient_id',
        'session_plan_id',
        'date',
        'start_time',
        'end_time',
        'status',
        'payment_status',
        'payment_method',
        'amount',
        'notes',
        'preparation_notes',
    ];

    protected $casts = [
        'date' => 'date:Y-m-d',
        'amount' => 'decimal:2',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function sessionPlan(): BelongsTo
    {
        return $this->belongsTo(SessionPlan::class);
    }
}
