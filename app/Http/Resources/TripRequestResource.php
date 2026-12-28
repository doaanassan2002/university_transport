<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\TripRequest */
class TripRequestResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'direction' => $this->direction,
            'status' => $this->status,
            'trip_date' => $this->trip_date->toDateString(),
            // الوقت يلي اختاره الطالب (الوقت الرسمي للرحلة بيظهر لاحقاً بعد ما المشرف يعتمدها)
            'preferred_time' => substr($this->timeSlot->time, 0, 5),
            'stop' => [
                'id' => $this->stop->id,
                'name' => $this->stop->name,
            ],
            'can_modify' => $this->canModify(),
            'modify_deadline' => $this->modifyDeadline()->toIso8601String(),
        ];
    }
}