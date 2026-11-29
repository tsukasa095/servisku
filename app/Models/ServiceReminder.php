<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceReminder extends Model
{
    use HasFactory;

    protected $fillable = [
        'vehicle_id',
        'title',
        'reminder_type',
        'target_date',
        'target_odometer',
        'threshold_days',
        'threshold_km',
        'is_active',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'target_date' => 'date',
            'target_odometer' => 'integer',
            'threshold_days' => 'integer',
            'threshold_km' => 'integer',
            'is_active' => 'boolean',
            'completed_at' => 'datetime',
            'last_notified_at' => 'datetime',

            'date_notified_7_days_at' => 'datetime',
            'date_notified_3_days_at' => 'datetime',
            'date_notified_due_at' => 'datetime',

            'odometer_notified_500_km_at' => 'datetime',
            'odometer_notified_200_km_at' => 'datetime',
            'odometer_notified_due_at' => 'datetime',
        ];
    }

    /**
     * Relasi: pengingat dimiliki oleh satu kendaraan.
     */
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    /**
     * Memeriksa apakah pengingat sudah diselesaikan.
     */
    public function isCompleted(): bool
    {
        return $this->completed_at !== null;
    }
}
