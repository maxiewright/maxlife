<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRoutineRequest extends FormRequest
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
            'time_of_day' => ['required', 'in:morning,afternoon,evening,anytime'],
            'days_of_week' => ['nullable', 'array'],
            'reminder_time' => ['nullable', 'date_format:H:i'],
            'xp_value' => ['required', 'integer', 'min:0'],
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
            'name.required' => 'The routine name is required.',
            'time_of_day.required' => 'The time of day is required.',
            'time_of_day.in' => 'The time of day must be one of: morning, afternoon, evening, anytime.',
            'xp_value.required' => 'The XP value is required.',
            'xp_value.min' => 'The XP value must be at least 0.',
        ];
    }
}
