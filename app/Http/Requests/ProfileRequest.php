<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->profile !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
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
            'family_details' => ['nullable', 'string', 'max:2000'],
            'father_occupation' => ['nullable', 'string', 'max:120'],
            'mother_occupation' => ['nullable', 'string', 'max:120'],
            'siblings' => ['nullable', 'integer', 'min:0', 'max:20'],
            'partner_age_min' => ['nullable', 'integer', 'min:18', 'max:65'],
            'partner_age_max' => ['nullable', 'integer', 'min:18', 'max:65', 'gte:partner_age_min'],
            'partner_education' => ['nullable', 'string', 'max:160'],
            'partner_expectations' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => __('আপনার নাম লিখুন।'),
            'date_of_birth.before' => __('বয়স কমপক্ষে ১৮ বছর হতে হবে।'),
            'district.in' => __('তালিকা থেকে জেলা নির্বাচন করুন।'),
            'phone.regex' => __('সঠিক ১১ ডিজিটের মোবাইল নম্বর লিখুন (যেমন: 01712345678)।'),
            'partner_age_max.gte' => __('সঙ্গীর সর্বোচ্চ বয়স সর্বনিম্ন বয়সের সমান বা বেশি হতে হবে।'),
            'about.max' => __('নিজের সম্পর্কে ২০০০ অক্ষরের মধ্যে লিখুন।'),
            'family_details.max' => __('পারিবারিক বিবরণ ২০০০ অক্ষরের মধ্যে লিখুন।'),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => __('নাম'),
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
            'family_details' => __('পারিবারিক বিবরণ'),
            'father_occupation' => __('পিতার পেশা'),
            'mother_occupation' => __('মাতার পেশা'),
            'siblings' => __('ভাই-বোনের সংখ্যা'),
            'partner_age_min' => __('সঙ্গীর সর্বনিম্ন বয়স'),
            'partner_age_max' => __('সঙ্গীর সর্বোচ্চ বয়স'),
            'partner_education' => __('সঙ্গীর শিক্ষা'),
            'partner_expectations' => __('প্রত্যাশিত সঙ্গী'),
        ];
    }
}
