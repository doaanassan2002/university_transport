<?php

namespace App\Http\Requests\TimeSlot;

use App\Enums\TripDirection;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TimeSlotRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // الصلاحية (مشرف/طالب) بتتحقق بالـ route عبر middleware الدور
    }

    public function rules(): array
    {
        return match ($this->method()) {

            // إضافة وقت جديد
            'POST' => [
                'direction' => ['required', Rule::enum(TripDirection::class)],
                'time' => [
                    'bail', // إذا فشلت قاعدة بنوقف وما منكمل الباقي
                    'required',
                    'date_format:H:i',
                    $this->stepRule(),
                    Rule::unique('time_slots', 'time')->where('direction', $this->input('direction')),
                ],
                'is_active' => ['sometimes', 'boolean'],
            ],

            // تفعيل أو تعطيل وقت
            'PATCH' => [
                'is_active' => ['required', 'boolean'],
            ],

            // عرض القائمة (GET): فلتر الاتجاه اختياري
            default => [
                'direction' => ['sometimes', Rule::enum(TripDirection::class)],
            ],
        };
    }

    /** الدقائق لازم تكون من مضاعفات الخطوة (15 افتراضياً): 07:00 و07:15 مسموحين، 07:10 لأ */
    private function stepRule(): \Closure
    {
        return function (string $attribute, mixed $value, \Closure $fail) {
            $step = config('transport.time_slot_step_minutes');
            $minutes = (int) substr((string) $value, 3, 2);

            if ($minutes % $step !== 0) {
                $fail("الوقت لازم يكون من مضاعفات {$step} دقيقة (مثل 07:00 أو 07:{$step}).");
            }
        };
    }
}