<?php

namespace App\Http\Requests\Api\V1;

use App\Enums\Degree;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEducationRequest extends FormRequest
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
        $degrees = array_map(fn ($degree) => $degree->value, Degree::cases());

        return [
        'institution' => 'sometimes|required|string|max:255',
        'degree' => ['sometimes','required','string', Rule::in($degrees)],
        'field_of_study' => 'sometimes|required|string|max:255',
        'start_date' => 'sometimes|required|date|before:today',
        'end_date' => 'sometimes|nullable|date',
        'grade' => 'sometimes|required|numeric',
        'status' => 'sometimes|required|in:active,finished',
        'description' => 'sometimes|nullable',
        'certificate' => 'sometimes|nullable|file|mimes:pdf|max:10240',
        'script' => 'sometimes|nullable|file|mimes:pdf|max:10240',
        ];

    }
}
