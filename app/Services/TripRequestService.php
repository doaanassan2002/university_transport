<?php

namespace App\Services;

use App\Enums\TripRequestStatus;
use App\Models\TripRequest;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

class TripRequestService
{
    public function create(User $student, array $data): TripRequest
    {
        $this->ensureBookingIsOpen($data['trip_date']);

        try {
            $tripRequest = TripRequest::create([
                'student_id' => $student->id,
                'direction' => $data['direction'],
                'trip_date' => $data['trip_date'],
                'stop_id' => $data['stop_id'],
                'time_slot_id' => $data['time_slot_id'],
                'status' => TripRequestStatus::Pending,
            ]);
        } catch (UniqueConstraintViolationException) {
            // القاعدة رفضت لأنو عند الطالب طلب فعّال بنفس الاتجاه والتاريخ
            // (استعلام واحد بدل فحص + إدخال، وبيغطي كمان لو انبعت طلبين بنفس اللحظة)
            throw ValidationException::withMessages([
                'trip_date' => ['عندك طلب فعّال لنفس الاتجاه بهالتاريخ، عدّليه أو ألغيه أولاً'],
            ]);
        }

        return $tripRequest->load(['stop', 'timeSlot']);
    }

    /** بعد الساعة المحددة (6 م) من اليوم السابق للرحلة، المشرف بيكون بدأ يخطط، فما منقبل طلبات جديدة */
    private function ensureBookingIsOpen(string $tripDate): void
    {
        $deadline = TripRequest::deadlineFor(Carbon::parse($tripDate));

        if (now()->gte($deadline)) {
            throw ValidationException::withMessages([
                'trip_date' => ['انتهى وقت التسجيل لهالتاريخ'],
            ]);
        }
    }
}