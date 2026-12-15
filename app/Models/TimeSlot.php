<?php

namespace App\Models;
use App\Enums\TripDirection;
use Illuminate\Database\Eloquent\Model;

class TimeSlot extends Model
{
    
    protected $fillable = ['direction', 'time', 'is_active'];

    protected function casts(): array
    {
        return [
            'direction' => TripDirection::class,
            'is_active' => 'boolean',
        ];
    }
}
