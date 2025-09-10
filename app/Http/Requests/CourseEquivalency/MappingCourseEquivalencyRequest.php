<?php

namespace App\Http\Requests\CourseEquivalency;

use Illuminate\Foundation\Http\FormRequest;

class MappingCourseEquivalencyRequest extends FormRequest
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
            "course_equivalency_id" => "string|nullable",
            "course_ids" => "array|required",
            "course_ids.*" => "string|required",
            "content_type" => "string|required",
        ];
    }
}
