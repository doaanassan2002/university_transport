<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\TripDirection;
use App\Enums\TripStatus;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Trip extends Model
{
    protected $fillable = ['trip_date', 'direction', 'time_slot_id', 'vehicle_id', 'status'];

    protected function casts(): array
    {
        return [
            'trip_date' => 'date',
            'direction' => TripDirection::class,
            'status' => TripStatus::class,
        ];
    }

    public function timeSlot(): BelongsTo
    {
        return $this->belongsTo(TimeSlot::class);
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    /** طلبات الطلاب الموزّعين على هالرحلة (قائمة الركاب) */
    public function requests(): HasMany
    {
        return $this->hasMany(TripRequest::class);
    }
}
