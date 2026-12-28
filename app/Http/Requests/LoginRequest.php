<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'email.required' => __('ইমেইল ঠিকানা লিখুন।'),
            'email.email' => __('সঠিক ইমেইল ঠিকানা লিখুন।'),
            'password.required' => __('পাসওয়ার্ড লিখুন।'),
        ];
    }
}
