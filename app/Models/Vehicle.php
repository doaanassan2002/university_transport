<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Trip;
class Vehicle extends Model
{
    protected $fillable = ['number', 'plate', 'capacity', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function trips(): HasMany
    {
        return $this->hasMany(Trip::class);
    }
}
