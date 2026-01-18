<?php

namespace App\Http\Requests\Api\V1;

use App\Enums\Degree;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEducationRequest extends FormRequest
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
        'institution' => 'required|string|max:255',
        'degree' => ['required','string', Rule::in($degrees)],
        'field_of_study' => 'required|string|max:255',
        'start_date' => 'required|date|before:today',
        'end_date' => 'nullable|date',
        'grade' => 'required|numeric',
        'status' => 'required|in:active,finished',
        'description' => 'nullable',
        'certificate_url' => 'nullable|file|mimes:pdf|max:10240',
        'script_url' => 'nullable|file|mimes:pdf|max:10240',
        ];
    }
}
