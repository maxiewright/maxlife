<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMilestoneRequest extends FormRequest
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
            'title' => ['required', 'string', 'max:255'],
            'date_start' => ['date'],
            'date_end' => ['date', 'after_or_equal:date_start'],
            'status' => ['string', 'in:pending,in_progress,completed,skipped'],
            'notes' => ['nullable', 'string'],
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
            'title.required' => 'The milestone title is required.',
            'date_end.after_or_equal' => 'The end date must be on or after the start date.',
            'status.in' => 'The status must be one of: pending, in_progress, completed, skipped.',
        ];
    }
}
