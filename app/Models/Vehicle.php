<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'brand',
        'model',
        'vehicle_type',
        'plate_number',
        'year',
        'current_odometer',
        'purchase_date',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'current_odometer' => 'integer',
            'purchase_date' => 'date',
        ];
    }

    // Relasi: kendaraan dimiliki oleh satu pengguna
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: kendaraan memiliki banyak catatan servis
    public function serviceRecords(): HasMany
    {
        return $this->hasMany(ServiceRecord::class);
    }

    // Relasi: kendaraan memiliki banyak pengingat servis
    public function serviceReminders(): HasMany
    {
        return $this->hasMany(ServiceReminder::class);
    }
}
