<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ContactMessageRequest extends FormRequest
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
            'name'     => ['required', 'string', 'min:2', 'max:100', "regex:/^\p{L}[\p{L}\s.'-]*$/u"],
            'email'    => ['required', 'email', 'max:100'],
            'subject'  => ['required', 'string', 'max:150'],
            'message'  => ['required', 'string', 'min:10', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.regex'        => 'The name may only contain letters, spaces, hyphens, aprostrophes and full stops, and must start with a letter.',
            'message.required'  => 'Please enter a message (at least 10 characters).',
            'message.min'       => 'Your message must be at least 10 characters long.',
        ];
    }
} 