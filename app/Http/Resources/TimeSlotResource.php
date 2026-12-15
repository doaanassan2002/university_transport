<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\TimeSlot */
class TimeSlotResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'direction' => $this->direction,
            // القاعدة بتخزن 07:30:00، وللتطبيق بنرسل 07:30
            'time' => substr($this->time, 0, 5),

            // حقل إضافي للمشرف فقط
            $this->mergeWhen($request->user()->hasRole('supervisor'), [
                'is_active' => $this->is_active,
            ]),
        ];
    }
}