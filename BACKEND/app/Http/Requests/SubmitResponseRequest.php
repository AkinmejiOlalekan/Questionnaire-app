<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SubmitResponseRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'question_id' => 'required|integer|exists:questions,id',
            'question_type' => 'required|string|in:single_choice,multiple_choice,free_text',
            'text_response' => 'nullable|string',
            'selected_option_ids' => 'nullable|array',
            'selected_option_ids.*' => 'integer|exists:question_options,id',
            'time_spent_seconds' => 'nullable|integer',
        ];
    }
}
