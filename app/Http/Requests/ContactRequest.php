<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'regex:/^01[3-9]\d{8}$/'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => __('আপনার নাম লিখুন।'),
            'email.required' => __('ইমেইল ঠিকানা লিখুন।'),
            'email.email' => __('সঠিক ইমেইল ঠিকানা লিখুন।'),
            'phone.regex' => __('সঠিক ১১ ডিজিটের মোবাইল নম্বর লিখুন।'),
            'subject.required' => __('বার্তার বিষয় লিখুন।'),
            'message.required' => __('আপনার বার্তা লিখুন।'),
            'message.min' => __('বার্তাটি কমপক্ষে ১০ অক্ষরের হতে হবে।'),
        ];
    }
}
