<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegisterRequest extends FormRequest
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
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'gender' => ['required', Rule::in(array_keys(config('matrimony.genders')))],
            'date_of_birth' => ['required', 'date', 'before:-18 years', 'after:-80 years'],
            'marital_status' => ['required', Rule::in(array_keys(config('matrimony.marital_statuses')))],
            'religion' => ['required', Rule::in(config('matrimony.religions'))],
            'height_cm' => ['required', 'integer', 'min:130', 'max:210'],
            'district' => ['required', Rule::in(config('matrimony.districts'))],
            'phone' => ['required', 'string', 'regex:/^01[3-9]\d{8}$/'],
            'education_level' => ['required', Rule::in(config('matrimony.education_levels'))],
            'education' => ['required', 'string', 'max:160'],
            'occupation' => ['required', 'string', 'max:120'],
            'monthly_income' => ['nullable', 'integer', 'min:0', 'max:10000000'],
            'about' => ['nullable', 'string', 'max:2000'],
            'terms' => ['accepted'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => __('আপনার নাম লিখুন।'),
            'name.max' => __('নাম ১০০ অক্ষরের বেশি হতে পারবে না।'),
            'email.required' => __('ইমেইল ঠিকানা লিখুন।'),
            'email.email' => __('সঠিক ইমেইল ঠিকানা লিখুন।'),
            'email.unique' => __('এই ইমেইল দিয়ে ইতিমধ্যে একটি অ্যাকাউন্ট রয়েছে।'),
            'password.required' => __('একটি পাসওয়ার্ড দিন।'),
            'password.min' => __('পাসওয়ার্ড কমপক্ষে ৮ অক্ষরের হতে হবে।'),
            'password.confirmed' => __('পাসওয়ার্ড নিশ্চিতকরণ মেলেনি।'),
            'gender.required' => __('আপনি পাত্র না পাত্রী তা নির্বাচন করুন।'),
            'date_of_birth.required' => __('জন্ম তারিখ দিন।'),
            'date_of_birth.before' => __('নিবন্ধনের জন্য আপনার বয়স কমপক্ষে ১৮ বছর হতে হবে।'),
            'date_of_birth.after' => __('সঠিক জন্ম তারিখ দিন।'),
            'religion.required' => __('ধর্ম নির্বাচন করুন।'),
            'height_cm.required' => __('উচ্চতা দিন।'),
            'height_cm.min' => __('উচ্চতা কমপক্ষে ১৩০ সে.মি. হতে হবে।'),
            'height_cm.max' => __('উচ্চতা ২১০ সে.মি.-এর বেশি হতে পারবে না।'),
            'district.required' => __('জেলা নির্বাচন করুন।'),
            'district.in' => __('তালিকা থেকে জেলা নির্বাচন করুন।'),
            'phone.required' => __('মোবাইল নম্বর দিন।'),
            'phone.regex' => __('সঠিক ১১ ডিজিটের মোবাইল নম্বর লিখুন (যেমন: 01712345678)।'),
            'education_level.required' => __('শিক্ষার স্তর নির্বাচন করুন।'),
            'education_level.in' => __('শিক্ষার স্তর সঠিকভাবে নির্বাচন করুন।'),
            'education.required' => __('শিক্ষা প্রতিষ্ঠান বা বিষয়ের নাম লিখুন।'),
            'occupation.required' => __('আপনার পেশা লিখুন।'),
            'about.max' => __('নিজের সম্পর্কে ২০০০ অক্ষরের মধ্যে লিখুন।'),
            'terms.accepted' => __('এগিয়ে যেতে সেবার শর্তাবলি ও গোপনীয়তা নীতিতে সম্মতি দিন।'),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => __('নাম'),
            'email' => __('ইমেইল'),
            'password' => __('পাসওয়ার্ড'),
            'gender' => __('লিঙ্গ'),
            'date_of_birth' => __('জন্ম তারিখ'),
            'marital_status' => __('বৈবাহিক অবস্থা'),
            'religion' => __('ধর্ম'),
            'education_level' => __('শিক্ষার স্তর'),
            'education' => __('শিক্ষা প্রতিষ্ঠান'),
            'occupation' => __('পেশা'),
            'monthly_income' => __('মাসিক আয়'),
            'height_cm' => __('উচ্চতা'),
            'district' => __('জেলা'),
            'phone' => __('মোবাইল নম্বর'),
            'about' => __('নিজের সম্পর্কে'),
            'terms' => __('শর্তাবলি'),
        ];
    }
}
