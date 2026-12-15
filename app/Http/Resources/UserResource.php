<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\User */
class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'university_number' => $this->university_number,
            'email' => $this->email,
            'phone' => $this->phone,
            'role' => $this->roles->first()?->name,
            'locale' => $this->locale,
            'notifications_enabled' => $this->notifications_enabled,
        ];
    }
}