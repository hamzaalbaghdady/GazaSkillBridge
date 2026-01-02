<?php

namespace App\Http\Requests\Api\V1;

use App\Enums\ExperienceLevel;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateJobSeekerProfileRequest extends FormRequest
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
        $experiences = array_map(fn ($experience) => $experience->value, ExperienceLevel::cases());

        return [
            'title' => 'sometimes|required|max:255',
            'experience_level' => ['required', Rule::in($experiences)],
            'resume_url' => 'sometimes|required',
            'bio' => 'sometimes|required',
        ];
    }
}
