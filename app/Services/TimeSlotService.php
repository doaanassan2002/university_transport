<?php

namespace App\Services;

use App\Enums\TripDirection;
use App\Models\TimeSlot;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

class TimeSlotService
{
    /** كل الأوقات (للمشرف، بما فيها المعطّلة)، مع فلتر اتجاه اختياري */
    public function all(?TripDirection $direction = null): Collection
    {
        return TimeSlot::query()
            ->when($direction, fn ($q) => $q->where('direction', $direction->value))
            ->orderBy('direction')
            ->orderBy('time')
            ->get();
    }

    /** الأوقات الفعّالة فقط (للطالب). نفسها لكل الطلاب فبتنخزّن بالـ cache */
    public function active(?TripDirection $direction = null): Collection
    {
        return Cache::remember($this->cacheKey($direction), 600, function () use ($direction) {
            return TimeSlot::query()
                ->where('is_active', true)
                ->when($direction, fn ($q) => $q->where('direction', $direction->value))
                ->orderBy('direction')
                ->orderBy('time')
                ->get(['id', 'direction', 'time']);
        });
    }

    public function create(array $data): TimeSlot
    {
        $slot = TimeSlot::create($data + ['is_active' => true]);

        $this->forgetCache();

        return $slot;
    }

    public function setActive(TimeSlot $slot, bool $active): TimeSlot
    {
        $slot->update(['is_active' => $active]);

        $this->forgetCache();

        return $slot;
    }

    private function cacheKey(?TripDirection $direction): string
    {
        return 'time_slots:active:' . ($direction?->value ?? 'all');
    }

    /** بنمسح كل المفاتيح (ذهاب، عودة، الكل) لأنو أي تغيير ممكن يأثر عليهم */
    private function forgetCache(): void
    {
        foreach ([null, ...TripDirection::cases()] as $direction) {
            Cache::forget($this->cacheKey($direction));
        }
    }
}