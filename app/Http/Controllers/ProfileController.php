<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only([
            'gender',
            'religion',
            'marital_status',
            'education_level',
            'district',
            'height_min',
            'height_max',
            'age_min',
            'age_max',
            'q',
        ]);

        if ($request->filled('age_range')) {
            $range = explode('-', (string) $request->input('age_range'));

            if (count($range) === 2) {
                $filters['age_min'] = trim($range[0]);
                $filters['age_max'] = trim($range[1]);
            }
        }

        $sort = $request->string('sort')->toString();

        $query = Profile::query()->filter($filters);

        match ($sort) {
            'age_asc' => $query->orderBy('date_of_birth', 'desc'),
            'age_desc' => $query->orderBy('date_of_birth', 'asc'),
            'popular' => $query->orderByDesc('views'),
            default => $query->latest(),
        };

        $profiles = $query->paginate(9)->withQueryString();

        $interestedProfileIds = $request->user()
            ? $request->user()->sentInterests()->pluck('profile_id')->all()
            : [];

        return view('profiles.index', [
            'profiles' => $profiles,
            'filters' => $filters,
            'sort' => $sort,
            'interestedProfileIds' => $interestedProfileIds,
        ]);
    }

    public function show(Request $request, Profile $profile): View
    {
        $profile->increment('views');
        $profile->refresh();

        $similarProfiles = Profile::query()
            ->whereKeyNot($profile->getKey())
            ->where('gender', $profile->gender)
            ->orderByRaw('CASE WHEN district = ? THEN 0 ELSE 1 END', [$profile->district])
            ->latest()
            ->take(3)
            ->get();

        $hasInterest = $request->user()
            ? $request->user()->sentInterests()->where('profile_id', $profile->id)->exists()
            : false;

        $isOwnProfile = $request->user() && $request->user()->id === $profile->user_id;

        return view('profiles.show', compact('profile', 'similarProfiles', 'hasInterest', 'isOwnProfile'));
    }
}
