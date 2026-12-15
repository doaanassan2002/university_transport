<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\TripDirection;
use App\Enums\TripRequestStatus;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
class TripRequest extends Model
{
protected $fillable = [
        'student_id', 'direction', 'trip_date', 'stop_id',
        'time_slot_id', 'trip_id', 'status', 'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'trip_date' => 'date',
            'direction' => TripDirection::class,
            'status' => TripRequestStatus::class,
            'cancelled_at' => 'datetime',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function stop(): BelongsTo
    {
        return $this->belongsTo(Stop::class);
    }

    public function timeSlot(): BelongsTo
    {
        return $this->belongsTo(TimeSlot::class);
    }

    /** الرحلة يلي انوزّع عليها الطلب (null قبل التوزيع) */
    public function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }

    /**
     * آخر وقت للتسجيل/التعديل/الإلغاء لرحلة بتاريخ معيّن:
     * الساعة المحددة بالإعدادات (افتراضياً 6 م) من اليوم السابق للرحلة.
     */
    public static function deadlineFor(Carbon $tripDate): Carbon
    {
        return $tripDate->copy()
            ->startOfDay()
            ->subDay()
            ->setTimeFromTimeString(config('transport.modify_cutoff_time'));
    }

    public function modifyDeadline(): Carbon
    {
        return self::deadlineFor($this->trip_date);
    }

    public function canModify(): bool
    {
        return $this->status->isActive() && now()->lt($this->modifyDeadline());
    }
}
