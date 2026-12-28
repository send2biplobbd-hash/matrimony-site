<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileRequest;
use App\Models\Interest;
use App\Models\Profile;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user()->load('profile');
        $profile = $user->profile;

        $sentInterests = $user->sentInterests()
            ->with('profile')
            ->latest()
            ->take(5)
            ->get();

        $receivedInterests = $profile
            ? Interest::query()
                ->with('sender.profile')
                ->where('profile_id', $profile->id)
                ->latest()
                ->take(5)
                ->get()
            : collect();

        $stats = [
            'sent' => $user->sentInterests()->count(),
            'received' => $profile ? Interest::query()->where('profile_id', $profile->id)->count() : 0,
            'views' => $profile->views ?? 0,
            'completeness' => $profile?->completeness() ?? 0,
        ];

        return view('dashboard.index', compact('user', 'profile', 'sentInterests', 'receivedInterests', 'stats'));
    }

    public function editProfile(Request $request): View
    {
        $profile = $request->user()->profile;

        abort_if($profile === null, 404);

        return view('dashboard.profile', compact('profile'));
    }

    public function updateProfile(ProfileRequest $request): RedirectResponse
    {
        $user = $request->user();
        $profile = $user->profile;

        abort_if($profile === null, 404);

        $data = $request->validated();
        $data['division'] = Profile::divisionForDistrict($data['district']);

        DB::transaction(function () use ($user, $profile, $data): void {
            $profile->update($data);

            if ($user->name !== $data['name']) {
                $user->update(['name' => $data['name']]);
            }
        });

        return redirect()
            ->route('dashboard.profile.edit')
            ->with('status', __('আপনার প্রোফাইল সফলভাবে সংরক্ষণ করা হয়েছে।'));
    }

    public function interests(Request $request): View
    {
        $user = $request->user()->load('profile');
        $profile = $user->profile;
        $tab = $request->input('tab') === 'received' ? 'received' : 'sent';

        $sentInterests = $user->sentInterests()
            ->with('profile')
            ->latest()
            ->get();

        $receivedInterests = $profile
            ? Interest::query()
                ->with('sender.profile')
                ->where('profile_id', $profile->id)
                ->latest()
                ->get()
            : collect();

        return view('dashboard.interests', compact('tab', 'sentInterests', 'receivedInterests', 'profile'));
    }
}
