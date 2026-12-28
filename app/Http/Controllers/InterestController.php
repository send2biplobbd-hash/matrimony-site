<?php

namespace App\Http\Controllers;

use App\Models\Interest;
use App\Models\Profile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class InterestController extends Controller
{
    public function toggle(Request $request, Profile $profile): RedirectResponse
    {
        if ($request->user()->id === $profile->user_id) {
            return back()->with('error', __('নিজের প্রোফাইলে আগ্রহ পাঠানো সম্ভব নয়।'));
        }

        $existing = Interest::query()
            ->where('sender_id', $request->user()->id)
            ->where('profile_id', $profile->id)
            ->first();

        if ($existing) {
            $existing->delete();

            return back()->with('status', __('আগ্রহ প্রত্যাহার করা হয়েছে।'));
        }

        Interest::create([
            'sender_id' => $request->user()->id,
            'profile_id' => $profile->id,
        ]);

        return back()->with('status', __('আগ্রহ পাঠানো হয়েছে। প্রোফাইল মালিক শীঘ্রই উত্তর দেবেন।'));
    }
}
