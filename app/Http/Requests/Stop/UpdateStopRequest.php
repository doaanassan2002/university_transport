<?php

namespace App\Http\Requests\Stop;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

// بيتحقق من بيانات "تعديل موقع". PUT: لازم تنبعت كل الحقول
class UpdateStopRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['name' => trim((string) $this->name)]);
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required', 'string', 'min:2', 'max:100',
                // فريد، مع استثناء الموقع الحالي حتى يقدر يحتفظ باسمه
                Rule::unique('stops', 'name')->ignore($this->route('stop')),
            ],
            'travel_minutes' => ['required', 'integer', 'between:1,240'],
            'is_active' => ['required', 'boolean'],
        ];
    }
}
