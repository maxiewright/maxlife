<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateHabitRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'icon' => ['nullable', 'string', 'max:255'],
            'color' => ['nullable', 'string', 'max:7'],
            'frequency_type' => ['required', 'in:daily,weekly,monthly'],
            'frequency_target' => ['required', 'integer', 'min:1'],
            'frequency_days' => ['nullable', 'array'],
            'reminder_time' => ['nullable', 'date_format:H:i'],
            'xp_value' => ['required', 'integer', 'min:0'],
            'is_positive' => ['boolean'],
            'is_active' => ['boolean'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'The habit name is required.',
            'frequency_type.required' => 'The frequency type is required.',
            'frequency_type.in' => 'The frequency type must be one of: daily, weekly, monthly.',
            'frequency_target.required' => 'The frequency target is required.',
            'frequency_target.min' => 'The frequency target must be at least 1.',
            'xp_value.required' => 'The XP value is required.',
            'xp_value.min' => 'The XP value must be at least 0.',
        ];
    }
}
