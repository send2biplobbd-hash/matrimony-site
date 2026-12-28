<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MembershipPayment;
use App\Models\User;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'members' => User::query()->where('is_admin', false)->count(),
            'active' => User::query()->where('membership_expires_at', '>', now())->count(),
            'pending' => MembershipPayment::query()->pending()->count(),
            'revenue' => (int) MembershipPayment::query()
                ->where('status', MembershipPayment::STATUS_APPROVED)
                ->sum('amount'),
        ];

        $pendingPayments = MembershipPayment::query()
            ->with('user')
            ->pending()
            ->latest()
            ->take(6)
            ->get();

        $recentMembers = User::query()
            ->where('is_admin', false)
            ->with('profile')
            ->latest()
            ->take(6)
            ->get();

        return view('admin.dashboard', compact('stats', 'pendingPayments', 'recentMembers'));
    }
}
