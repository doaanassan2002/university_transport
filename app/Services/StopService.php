<?php

namespace App\Services;

use App\Models\Stop;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

class StopService
{
    private const ACTIVE_CACHE_KEY = 'stops:active';

    /** كل المواقع (للمشرف، بما فيها المعطّلة). عددها صغير فما في داعي لـ pagination */
    public function all(): Collection
    {
        return Stop::orderBy('name')->get();
    }

    /** المواقع الفعّالة فقط (للطالب). نفسها لكل الطلاب فبتنخزّن بالـ cache */
    public function active(): Collection
    {
        return Cache::remember(self::ACTIVE_CACHE_KEY, 600, function () {
            return Stop::where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name']);
        });
    }

    public function create(array $data): Stop
    {
        $stop = Stop::create($data + ['is_active' => true]);

        $this->forgetCache();

        return $stop;
    }

    public function update(Stop $stop, array $data): Stop
    {
        $stop->update($data);

        $this->forgetCache();

        return $stop;
    }

    private function forgetCache(): void
    {
        Cache::forget(self::ACTIVE_CACHE_KEY);
    }
}