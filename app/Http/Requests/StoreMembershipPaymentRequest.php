<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMembershipPaymentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $plans = array_keys(array_filter(
            config('matrimony.membership_plans'),
            fn (array $plan): bool => ($plan['amount'] ?? null) !== null,
        ));

        $methods = array_keys(config('matrimony.membership_payment.methods'));

        return [
            'plan' => ['required', Rule::in($plans)],
            'method' => ['required', Rule::in($methods)],
            'sender_number' => [
                'required',
                'string',
                'max:30',
                Rule::when(
                    $this->input('method') !== 'bank',
                    ['regex:/^01[3-9]\d{8}$/'],
                ),
            ],
            'transaction_id' => ['required', 'string', 'max:60', 'unique:membership_payments,transaction_id'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'plan.required' => __('একটি সদস্যপদ প্ল্যান নির্বাচন করুন।'),
            'plan.in' => __('নির্বাচিত প্ল্যানটি সঠিক নয়।'),
            'method.required' => __('পেমেন্ট মাধ্যম নির্বাচন করুন।'),
            'method.in' => __('নির্বাচিত পেমেন্ট মাধ্যমটি সঠিক নয়।'),
            'sender_number.required' => __('যে নম্বর থেকে টাকা পাঠিয়েছেন সেটি লিখুন।'),
            'sender_number.regex' => __('সঠিক ১১ ডিজিটের মোবাইল নম্বর লিখুন (যেমন: 01712345678)।'),
            'transaction_id.required' => __('ট্রানজেকশন আইডি লিখুন।'),
            'transaction_id.unique' => __('এই ট্রানজেকশন আইডি আগে জমা দেওয়া হয়েছে।'),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'plan' => __('প্ল্যান'),
            'method' => __('পেমেন্ট মাধ্যম'),
            'sender_number' => __('প্রেরকের নম্বর'),
            'transaction_id' => __('ট্রানজেকশন আইডি'),
        ];
    }
}
