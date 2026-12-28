<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featuredProfiles = Profile::query()
            ->where('is_featured', true)
            ->latest()
            ->take(6)
            ->get();

        if ($featuredProfiles->count() < 6) {
            $featuredProfiles = $featuredProfiles->merge(
                Profile::query()
                    ->whereKeyNot($featuredProfiles->modelKeys())
                    ->latest()
                    ->take(6 - $featuredProfiles->count())
                    ->get(),
            );
        }

        $interestedProfileIds = [];

        if (auth()->check()) {
            $interestedProfileIds = auth()->user()->sentInterests()->pluck('profile_id')->all();
        }

        $stats = [
            'profiles' => Profile::count(),
            'verified' => Profile::query()->where('is_verified', true)->count(),
            'districts' => Profile::query()->distinct()->count('district'),
            'successful_matches' => 2500,
        ];

        return view('home', [
            'featuredProfiles' => $featuredProfiles,
            'stats' => $stats,
            'interestedProfileIds' => $interestedProfileIds,
        ]);
    }
}
