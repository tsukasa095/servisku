<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'vehicle_id',
        'service_date',
        'odometer',
        'service_type',
        'description',
        'workshop_name',
        'cost',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'service_date' => 'date',
            'odometer' => 'integer',
            'cost' => 'decimal:2',
        ];
    }

    // Relasi: catatan servis dimiliki oleh satu kendaraan
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }
}
