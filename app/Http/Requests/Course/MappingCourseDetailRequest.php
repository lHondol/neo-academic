<?php

namespace App\Http\Requests\Course;

use Illuminate\Foundation\Http\FormRequest;

class MappingCourseDetailRequest extends FormRequest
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
            "course_group_id" => "string|nullable",
            "course_department_id" => "string|nullable",
            "subdev_id" => "string|nullable",
            "credit" => "integer|nullable",
            "instructor" => "string|nullable",
            "student_ratio" => "integer|nullable",
            "scs_department_employee_id" => "string|nullable",
            "scc_department_employee_id" => "string|nullable",
            "ccc_department_employee_id" => "string|nullable",
        ];
    }
}
