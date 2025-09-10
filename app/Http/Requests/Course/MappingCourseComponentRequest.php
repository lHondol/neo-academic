<?php

namespace App\Http\Requests\Course;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class MappingCourseComponentRequest extends FormRequest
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
            "components" => "array|required",
            "components.*" => "array|required",
            "components.*.id" => "string|required",
            "components.*.weight_percentage" => "integer|required",
            "components.*.details" => "array|required|min:1",
            "components.*.details.*" => "array|required",
            "components.*.details.id" => "string|nullable",
            "components.*.details.*.name" => "string|required",
            "components.*.details.*.meeting_day" => "integer|nullable",
            "components.*.details.*.file_extensions" => "string|nullable",
            "components.*.details.*.notes" => "string|nullable",
        ];
    }

    public function withValidator(Validator $validator): void
{
    $validator->after(function ($validator) {
        $components = $this->input('components', []);

        foreach ($components as $componentIndex => $component) {
            $names = [];

            foreach ($component['details'] ?? [] as $detailIndex => $detail) {
                $name = $detail['name'] ?? null;

                if ($name && in_array($name, $names)) {
                    $validator->errors()->add(
                        "components.$componentIndex.details.$detailIndex.name",
                        "The name '$name' must be unique within this component.$componentIndex."
                    );
                }

                $names[] = $name;
            }
        }
    });
}
}
