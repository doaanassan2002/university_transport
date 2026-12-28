<?php

namespace App\Http\Requests\TripRequest;

use App\Enums\TripDirection;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

// بيتحقق من بيانات طلب الرحلة (ذهاب أو عودة). لاحقاً منضيف حالات التعديل والعرض بنفس الملف.
class TripRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // الصلاحية (طالب فقط) بتتحقق بالـ route عبر role:student
    }

    public function rules(): array
    {
        return match ($this->method()) {

            'POST' => [
                'direction' => ['required', Rule::enum(TripDirection::class)],

                // من بكرا وحتى آخر يوم مسموح (14 يوم افتراضياً). وقت الإغلاق (6 م) بيتفحص بالـ Service
                'trip_date' => [
                    'bail',
                    'required',
                    'date_format:Y-m-d',
                    'after_or_equal:' . now()->addDay()->toDateString(),
                    'before_or_equal:' . now()->addDays(config('transport.booking_window_days'))->toDateString(),
                ],

                // الموقع لازم يكون موجود وفعّال
                'stop_id' => [
                    'required', 'integer',
                    Rule::exists('stops', 'id')->where('is_active', true),
                ],

                // الوقت لازم يكون فعّال ومن نفس اتجاه الرحلة (وقت عودة ما بيصلح لطلب ذهاب)
                'time_slot_id' => [
                    'required', 'integer',
                    Rule::exists('time_slots', 'id')
                        ->where('is_active', true)
                        ->where('direction', $this->input('direction')),
                ],
            ],

            default => [],
        };
    }
}