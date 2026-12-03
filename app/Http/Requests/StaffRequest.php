<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StaffRequest extends FormRequest
{
    // Allow the request
    public function authorize(): bool
    {
        return true;
    }

    // Staff validation rules
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];
    }

    // Error messages
    public function messages(): array
    {
        return [
            'name.required' => 'The staff name is required.',
            'position.required' => 'The position is required.',
            'phone.required' => 'The phone number is required.',
            'email.required' => 'The email address is required.',
            'email.email' => 'Enter a valid email address.',
            'photo.image' => 'The photo must be an image.',
            'photo.mimes' => 'The photo must be JPG, JPEG or PNG.',
            'photo.max' => 'The photo must not be larger than 2MB.',
        ];
    }
}
