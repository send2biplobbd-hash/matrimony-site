@extends('layouts.dashboard')

@section('title', __('ড্যাশবোর্ড').' — '.__('জীবনসঙ্গী'))

@section('dashboard')
    <div class="dash-header">
        <div>
            <h1>{{ __('স্বাগতম,') }} {{ \Illuminate\Support\Str::words($user->name, 1, '') }}</h1>
            <p>{{ __('আজ আপনার প্রোফাইলের সর্বশেষ অবস্থা ও নতুন আগ্রহগুলো দেখে নিন।') }}</p>
        </div>
        <a href="{{ route('dashboard.profile.edit') }}" class="btn btn--primary btn--sm">
            <x-icon name="sliders" />
            {{ __('প্রোফাইল সম্পাদনা') }}
        </a>
    </div>

    <div class="dash-stats">
        <div class="dash-stat">
            <span class="dash-stat__label"><x-icon name="eye" /> {{ __('প্রোফাইল ভিজিট') }}</span>
            <span class="dash-stat__value">{{ \App\Support\Bengali::num(number_format($stats['views'])) }}</span>
        </div>
        <div class="dash-stat">
            <span class="dash-stat__label"><x-icon name="heart" /> {{ __('পাঠানো আগ্রহ') }}</span>
            <span class="dash-stat__value">{{ \App\Support\Bengali::num($stats['sent']) }}</span>
        </div>
        <div class="dash-stat">
            <span class="dash-stat__label"><x-icon name="users" /> {{ __('প্রাপ্ত আগ্রহ') }}</span>
            <span class="dash-stat__value">{{ \App\Support\Bengali::num($stats['received']) }}</span>
        </div>
        <div class="dash-stat">
            <span class="dash-stat__label"><x-icon name="award" /> {{ __('প্রোফাইল সম্পূর্ণতা') }}</span>
            <span class="dash-stat__value">{{ \App\Support\Bengali::num($stats['completeness']) }}%</span>
        </div>
    </div>

    @if ($stats['completeness'] < 100)
        <div class="dash-panel">
            <div class="dash-panel__head">
                <h2>{{ __('আপনার প্রোফাইল আরও শক্তিশালী করুন') }}</h2>
                <span class="badge badge--gold">{{ \App\Support\Bengali::num($stats['completeness']) }}% {{ __('সম্পূর্ণ') }}</span>
            </div>
            <p class="text-muted" style="margin-top: 0; font-size: 0.85rem;">
                {{ __('বিস্তারিত পারিবারিক তথ্য ও সঙ্গী প্রত্যাশা যোগ করলে উপযুক্ত মিল পাওয়ার সম্ভাবনা বাড়ে।') }}
            </p>
            <div class="progress" style="margin: 0.7rem 0 1rem;">
                <span style="width: {{ $stats['completeness'] }}%"></span>
            </div>
            <a href="{{ route('dashboard.profile.edit') }}" class="btn btn--outline btn--sm">{{ __('বাকি তথ্য পূরণ করুন') }}</a>
        </div>
    @endif

    <div class="dash-grid">
        <section class="dash-panel">
            <div class="dash-panel__head">
                <h2>{{ __('সাম্প্রতিক প্রাপ্ত আগ্রহ') }}</h2>
                <a href="{{ route('dashboard.interests', ['tab' => 'received']) }}" class="link-arrow">{{ __('সব দেখুন') }} <x-icon name="arrow-right" /></a>
            </div>

            @forelse ($receivedInterests as $interest)
                @php($senderProfile = $interest->sender->profile)
                <div class="interest-row">
                    <x-avatar :name="$interest->sender->name" :tone="($interest->sender_id % 6)" size="sm" />
                    <div class="interest-row__info">
                        <strong>{{ $interest->sender->name }}</strong>
                        <span>{{ $senderProfile?->occupation ?? __('প্রোফাইল তথ্য সীমিত') }} · {{ $senderProfile ? __($senderProfile->district) : '' }}</span>
                    </div>
                    <div class="interest-row__actions">
                        @if ($senderProfile)
                            <a href="{{ route('profiles.show', $senderProfile) }}" class="btn btn--outline btn--sm">{{ __('দেখুন') }}</a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="mini-empty">
                    {{ __('এখনো কোনো আগ্রহ পেয়েছেন। প্রোফাইল সম্পূর্ণ করলে আগ্রহ পাওয়ার সম্ভাবনা বাড়ে।') }}
                </div>
            @endforelse
        </section>

        <section class="dash-panel">
            <div class="dash-panel__head">
                <h2>{{ __('আপনার পাঠানো আগ্রহ') }}</h2>
                <a href="{{ route('dashboard.interests') }}" class="link-arrow">{{ __('সব দেখুন') }} <x-icon name="arrow-right" /></a>
            </div>

            @forelse ($sentInterests as $interest)
                <div class="interest-row">
                    <x-avatar :name="$interest->profile->name" :tone="$interest->profile->tone" size="sm" />
                    <div class="interest-row__info">
                        <strong>{{ $interest->profile->name }}</strong>
                        <span>{{ $interest->profile->occupation }} · {{ __($interest->profile->district) }}</span>
                    </div>
                    <div class="interest-row__actions">
                        <a href="{{ route('profiles.show', $interest->profile) }}" class="btn btn--outline btn--sm">{{ __('দেখুন') }}</a>
                    </div>
                </div>
            @empty
                <div class="mini-empty">
                    {{ __('আপনি এখনো কোনো প্রোফাইলে আগ্রহ পাঠাননি।') }}
                    <a href="{{ route('profiles.index') }}" style="font-weight: 600;">{{ __('পাত্র-পাত্রী দেখুন') }} →</a>
                </div>
            @endforelse
        </section>

        <section class="dash-panel">
            <div class="dash-panel__head">
                <h2>{{ __('আমার প্রোফাইল') }}</h2>
                <a href="{{ route('dashboard.profile.edit') }}" class="link-arrow">{{ __('সম্পাদনা') }} <x-icon name="arrow-right" /></a>
            </div>

            @if ($profile)
                <div class="profile-preview">
                    <x-avatar :name="$profile->name" :tone="$profile->tone" size="lg" />
                    <div class="profile-preview__info">
                        <strong>{{ $profile->name }}</strong>
                        <span>{{ $profile->profile_code }} · {{ __($profile->gender_label) }}</span>
                        <span>{{ $profile->occupation }} · {{ __($profile->district) }}</span>
                    </div>
                </div>
                <div style="display: flex; gap: 0.5rem; flex-wrap: wrap; margin-top: 0.9rem;">
                    <a href="{{ route('profiles.show', $profile) }}" class="btn btn--outline btn--sm">{{ __('প্রোফাইল দেখুন') }}</a>
                    <a href="{{ route('dashboard.profile.edit') }}" class="btn btn--primary btn--sm">{{ __('তথ্য আপডেট') }}</a>
                </div>
            @else
                <div class="mini-empty">{{ __('আপনার প্রোফাইল পাওয়া যায়নি। সহায়তা টিমের সাথে যোগাযোগ করুন।') }}</div>
            @endif
        </section>

        <section class="dash-panel">
            <div class="dash-panel__head">
                <h2>{{ __('সদস্যপদ') }}</h2>
                <a href="{{ route('dashboard.membership') }}" class="link-arrow">{{ __('ব্যবস্থাপনা') }} <x-icon name="arrow-right" /></a>
            </div>

            @if ($user->hasActiveMembership())
                <div class="membership-mini">
                    <span class="badge badge--gold"><x-icon name="award" /> {{ __('সক্রিয় সদস্য') }}</span>
                    <strong>{{ __($user->membershipPlanName()) }}</strong>
                    <span>{{ __('মেয়াদ শেষ') }} {{ \App\Support\Bengali::date($user->membership_expires_at) }} · {{ __(':count দিন বাকি', ['count' => \App\Support\Bengali::num($user->membershipDaysLeft())]) }}</span>
                </div>
                <a href="{{ route('dashboard.membership') }}" class="btn btn--outline btn--sm" style="margin-top: 0.9rem;">{{ __('সদস্যপদ নবায়ন করুন') }}</a>
            @else
                <p class="text-muted" style="margin-top: 0; font-size: 0.85rem;">
                    {{ __('মাসিক ২০০৳ বা ৩ মাসে ৫০০৳ দিয়ে প্রিমিয়াম সুবিধা নিন। পেমেন্ট যাচাইয়ের পর সদস্যপদ স্বয়ংক্রিয়ভাবে চালু হবে।') }}
                </p>
                <a href="{{ route('dashboard.membership') }}" class="btn btn--primary btn--sm">{{ __('সদস্যপদ নিন') }}</a>
            @endif
        </section>

        <section class="dash-panel">
            <div class="dash-panel__head">
                <h2>{{ __('ম্যাচ বাড়ানোর পরামর্শ') }}</h2>
            </div>
            <ul class="tip-list">
                <li><x-icon name="check-circle" /> {{ __('প্রোফাইলে স্পষ্ট ও সাম্প্রতিক ছবি যোগ করলে আগ্রহ বেশি পাওয়া যায়।') }}</li>
                <li><x-icon name="check-circle" /> {{ __('পরিবার ও সঙ্গী প্রত্যাশা বিস্তারিত লিখুন — এটি বিশ্বাস তৈরিতে সহায়তা করে।') }}</li>
                <li><x-icon name="check-circle" /> {{ __('নিয়মিত নতুন প্রোফাইল দেখুন এবং মানানসই প্রোফাইলে আগ্রহ পাঠান।') }}</li>
                <li><x-icon name="shield" /> {{ __('যোগাযোগের আগে সর্বদা প্রোফাইল যাচাইয়ের ব্যাজ দেখে নিন।') }}</li>
            </ul>
        </section>
    </div>
@endsection
