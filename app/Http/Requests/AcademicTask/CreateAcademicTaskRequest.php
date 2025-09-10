<?php

namespace App\Http\Requests\AcademicTask;

use Illuminate\Foundation\Http\FormRequest;

class CreateAcademicTaskRequest extends FormRequest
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
            "prefix_name" => "string|required",
            "name" => "string|nullable"
        ];
    }
}
