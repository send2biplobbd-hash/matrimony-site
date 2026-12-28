<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MembershipPayment;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $status = in_array($request->query('status'), [
            MembershipPayment::STATUS_PENDING,
            MembershipPayment::STATUS_APPROVED,
            MembershipPayment::STATUS_REJECTED,
        ], true) ? $request->query('status') : null;

        $counts = [
            'all' => MembershipPayment::query()->count(),
            'pending' => MembershipPayment::query()->pending()->count(),
            'approved' => MembershipPayment::query()->where('status', MembershipPayment::STATUS_APPROVED)->count(),
            'rejected' => MembershipPayment::query()->where('status', MembershipPayment::STATUS_REJECTED)->count(),
        ];

        $payments = MembershipPayment::query()
            ->with(['user', 'reviewer'])
            ->when($status, fn ($query, string $status) => $query->where('status', $status))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.payments', compact('payments', 'counts', 'status'));
    }

    public function approve(Request $request, MembershipPayment $payment): RedirectResponse
    {
        $approved = DB::transaction(function () use ($request, $payment): bool {
            $locked = MembershipPayment::query()->lockForUpdate()->find($payment->id);

            if (! $locked || $locked->status !== MembershipPayment::STATUS_PENDING) {
                return false;
            }

            $plan = config('matrimony.membership_plans.'.$locked->plan);

            if (! is_array($plan) || blank($plan['duration_months'] ?? null)) {
                return false;
            }

            $user = User::query()->lockForUpdate()->find($locked->user_id);

            if (! $user) {
                return false;
            }

            $base = $user->membership_expires_at?->isFuture()
                ? $user->membership_expires_at->copy()
                : now();

            $user->update([
                'membership_plan' => $locked->plan,
                'membership_expires_at' => $base->addMonths((int) $plan['duration_months']),
            ]);

            $locked->update([
                'status' => MembershipPayment::STATUS_APPROVED,
                'admin_note' => null,
                'reviewed_at' => now(),
                'reviewed_by' => $request->user()->id,
            ]);

            return true;
        });

        return $approved
            ? back()->with('status', __('পেমেন্ট অনুমোদিত হয়েছে এবং সদস্যপদ সক্রিয় করা হয়েছে।'))
            : back()->with('error', __('এই পেমেন্টটি আর যাচাইয়ের অপেক্ষায় নেই।'));
    }

    public function reject(Request $request, MembershipPayment $payment): RedirectResponse
    {
        $data = $request->validate([
            'admin_note' => ['nullable', 'string', 'max:500'],
        ]);

        $rejected = DB::transaction(function () use ($request, $payment, $data): bool {
            $locked = MembershipPayment::query()->lockForUpdate()->find($payment->id);

            if (! $locked || $locked->status !== MembershipPayment::STATUS_PENDING) {
                return false;
            }

            $locked->update([
                'status' => MembershipPayment::STATUS_REJECTED,
                'admin_note' => $data['admin_note'] ?? null,
                'reviewed_at' => now(),
                'reviewed_by' => $request->user()->id,
            ]);

            return true;
        });

        return $rejected
            ? back()->with('status', __('পেমেন্টটি বাতিল করা হয়েছে।'))
            : back()->with('error', __('এই পেমেন্টটি আর যাচাইয়ের অপেক্ষায় নেই।'));
    }
}
