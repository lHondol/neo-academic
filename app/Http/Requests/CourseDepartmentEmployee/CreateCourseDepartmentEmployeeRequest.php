<?php

namespace App\Http\Requests\CourseDepartmentEmployee;

use Illuminate\Foundation\Http\FormRequest;

class CreateCourseDepartmentEmployeeRequest extends FormRequest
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
            "course_department_id" => "string|required",
            "name" => "string|required",
            "lecturer_code" => "string|required",
            "email" => "string|nullable",
            "phone_number" => "string|nullable",
        ];
    }
}
