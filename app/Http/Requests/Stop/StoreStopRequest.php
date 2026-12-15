<?php

namespace App\Http\Requests\Stop;

use Illuminate\Foundation\Http\FormRequest;

// بيتحقق من بيانات "إضافة موقع جديد" قبل ما توصل للـ Controller
class StoreStopRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // الصلاحية (مشرف فقط) بتتحقق بالـ route عبر role:supervisor
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['name' => trim((string) $this->name)]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:100', 'unique:stops,name'],
            'travel_minutes' => ['required', 'integer', 'between:1,240'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
