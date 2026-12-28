<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMembershipPaymentRequest;
use App\Models\MembershipPayment;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MembershipController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $payments = $user->membershipPayments()->latest()->get();
        $pendingPayment = $payments->firstWhere('status', MembershipPayment::STATUS_PENDING);

        $plans = array_filter(
            config('matrimony.membership_plans'),
            fn (array $plan): bool => ($plan['amount'] ?? null) !== null,
        );

        return view('dashboard.membership', compact('user', 'payments', 'pendingPayment', 'plans'));
    }

    public function store(StoreMembershipPaymentRequest $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->membershipPayments()->pending()->exists()) {
            return back()
                ->withInput()
                ->with('error', __('আপনার একটি পেমেন্ট এখনো যাচাইয়ের অপেক্ষায় আছে। এটি অনুমোদন বা বাতিল হলে নতুন পেমেন্ট জমা দিতে পারবেন।'));
        }

        $plan = config('matrimony.membership_plans.'.$request->validated('plan'));

        abort_unless(is_array($plan) && filled($plan['amount'] ?? null), 422);

        $user->membershipPayments()->create([
            'plan' => $request->validated('plan'),
            'amount' => (int) $plan['amount'],
            'method' => $request->validated('method'),
            'sender_number' => $request->validated('sender_number'),
            'transaction_id' => $request->validated('transaction_id'),
            'status' => MembershipPayment::STATUS_PENDING,
        ]);

        return redirect()
            ->route('dashboard.membership')
            ->with('status', __('আপনার পেমেন্ট সফলভাবে জমা হয়েছে। যাচাইয়ের পর সদস্যপদ সক্রিয় করা হবে।'));
    }
}
