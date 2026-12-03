<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CourseRequest extends FormRequest
{
    // Allow the request
    public function authorize(): bool
    {
        return true;
    }

    // Course validation rules
    public function rules(): array
    {
        return [
            'course_code' => [
                'required',
                'string',
                'regex:/^[A-Z]{3}[0-9]{3}$/',
                Rule::unique('courses', 'code')->ignore($this->route('course')),
            ],

            'course_name' => 'required|string|max:255',
            'description' => 'required|string',
            'credits' => 'required|integer|min:1|max:4',
            'prerequisites' => 'nullable|string|max:255',
        ];
    }

    // Error messages
    public function messages(): array
    {
        return [
            'course_code.required' => 'The course code is required.',
            'course_code.regex' => 'Use 3 uppercase letters followed by 3 numbers.',
            'course_code.unique' => 'This course code already exists.',
            'course_name.required' => 'The course name is required.',
            'description.required' => 'The description is required.',
            'credits.required' => 'The credits are required.',
            'credits.min' => 'Credits must be at least 1.',
            'credits.max' => 'Credits cannot be more than 4.',
        ];
    }
}
