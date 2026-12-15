<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * شكل الموقع عند المشرف (كل التفاصيل)
 *
 * @mixin \App\Models\Stop
 */
class StopResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'travel_minutes' => $this->travel_minutes,
            'is_active' => $this->is_active,
        ];
    }
}