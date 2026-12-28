<?php

namespace App\Enums;

enum TripRequestStatus: string
{
    case Pending = 'pending';       // قيد المراجعة
    case Confirmed = 'confirmed';   // مؤكدة
    case Completed = 'completed';   // مكتملة
    case Cancelled = 'cancelled';   // ملغاة
    case Rejected = 'rejected';     // مرفوضة

    /** طلب لسا ممكن يصير أو يتعدّل */
    public function isActive(): bool
    {
        return in_array($this, [self::Pending, self::Confirmed], true);
    }
}