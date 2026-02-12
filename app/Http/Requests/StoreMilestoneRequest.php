<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMilestoneRequest extends FormRequest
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
            'date_start' => ['required', 'date'],
            'date_end' => ['required', 'date', 'after_or_equal:date_start'],
            'difficulty' => ['string', 'in:easy,medium,hard,very_hard,boss_level'],
            'xp_reward' => ['integer', 'min:0'],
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
            'date_start.required' => 'The start date is required.',
            'date_end.required' => 'The end date is required.',
            'date_end.after_or_equal' => 'The end date must be on or after the start date.',
            'difficulty.in' => 'The difficulty must be one of: easy, medium, hard, very_hard, boss_level.',
            'xp_reward.min' => 'The XP reward must be at least 0.',
        ];
    }
}
