@extends('layouts.dashboard')

@section('title', __('আগ্রহসমূহ').' — '.__('জীবনসঙ্গী'))

@section('dashboard')
    <div class="dash-header">
        <div>
            <h1>{{ __('আগ্রহসমূহ') }}</h1>
            <p>{{ __('আপনার পাঠানো ও প্রাপ্ত আগ্রহের তালিকা এখানে দেখুন। মানানসই প্রোফাইলে দ্রুত আগ্রহ জানান।') }}</p>
        </div>
        <a href="{{ route('profiles.index') }}" class="btn btn--primary btn--sm">
            <x-icon name="search" />
            {{ __('নতুন প্রোফাইল খুঁজুন') }}
        </a>
    </div>

    <div class="tabs">
        <a href="{{ route('dashboard.interests', ['tab' => 'sent']) }}" class="{{ $tab === 'sent' ? 'is-active' : '' }}">
            {{ __('পাঠানো') }} ({{ \App\Support\Bengali::num($sentInterests->count()) }})
        </a>
        <a href="{{ route('dashboard.interests', ['tab' => 'received']) }}" class="{{ $tab === 'received' ? 'is-active' : '' }}">
            {{ __('প্রাপ্ত') }} ({{ \App\Support\Bengali::num($receivedInterests->count()) }})
        </a>
    </div>

    @if ($tab === 'received')
        @php($prospects = $receivedInterests)
        @if (! $profile)
            <div class="mini-empty">{{ __('প্রাপ্ত আগ্রহ দেখতে আপনার প্রোফাইল সম্পূর্ণ করুন।') }}</div>
        @elseif ($prospects->isEmpty())
            <div class="empty-state">
                <div class="empty-state__icon"><x-icon name="heart" /></div>
                <h3>{{ __('এখনো কোনো আগ্রহ পাননি') }}</h3>
                <p>{{ __('প্রোফাইল সম্পূর্ণ করলে এবং নিয়মিত সক্রিয় থাকলে আগ্রহ পাওয়ার সম্ভাবনা বাড়ে।') }}</p>
                <a href="{{ route('dashboard.profile.edit') }}" class="btn btn--outline">{{ __('প্রোফাইল সম্পূর্ণ করুন') }}</a>
            </div>
        @else
            <div class="interests-list">
                @foreach ($prospects as $interest)
                    @php($sender = $interest->sender)
                    @php($senderProfile = $sender?->profile)
                    <div class="interest-card">
                        <x-avatar :name="$sender->name" :tone="($interest->sender_id % 6)" size="md" />
                        <div class="interest-card__info">
                            <strong>{{ $sender->name }}</strong>
                            @if ($senderProfile)
                                <span>{{ \App\Support\Bengali::num($senderProfile->age) }} {{ __('বছর') }} · {{ $senderProfile->education }} · {{ __($senderProfile->district) }}</span>
                            @endif
                            <span class="interest-card__meta">
                                <x-icon name="clock" />
                                {{ \App\Support\Bengali::date($interest->created_at) }}
                            </span>
                        </div>
                        <div class="interest-card__actions">
                            @if ($senderProfile)
                                <a href="{{ route('profiles.show', $senderProfile) }}" class="btn btn--outline btn--sm">{{ __('প্রোফাইল দেখুন') }}</a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="side-card" style="position: static; margin-top: 1rem;">
                <h3><x-icon name="shield" /> {{ __('নিরাপত্তা পরামর্শ') }}</h3>
                <p>{{ __('যোগাযোগের আগে প্রোফাইলটি ভালোভাবে দেখুন এবং পরিবারের সাথে আলোচনা করুন। কখনোই আর্থিক তথ্য বা পাসওয়ার্ড শেয়ার করবেন না।') }}</p>
            </div>
        @endif
    @else
        @if ($sentInterests->isEmpty())
            <div class="empty-state">
                <div class="empty-state__icon"><x-icon name="heart" /></div>
                <h3>{{ __('আপনি এখনো কোনো আগ্রহ পাঠাননি') }}</h3>
                <p>{{ __('পাত্র-পাত্রীর তালিকা থেকে মানানসই প্রোফাইল খুঁজে আগ্রহ জানান। আগ্রহ পাঠালে সেই প্রোফাইলের মালিক আপনাকে দেখতে পারবেন।') }}</p>
                <a href="{{ route('profiles.index') }}" class="btn btn--primary">{{ __('প্রোফাইল ব্রাউজ করুন') }}</a>
            </div>
        @else
            <div class="interests-list">
                @foreach ($sentInterests as $interest)
                    @php($target = $interest->profile)
                    <div class="interest-card">
                        <x-avatar :name="$target->name" :tone="$target->tone" size="md" />
                        <div class="interest-card__info">
                            <strong>{{ $target->name }}</strong>
                            <span>{{ \App\Support\Bengali::num($target->age) }} {{ __('বছর') }} · {{ $target->occupation }} · {{ __($target->district) }}</span>
                            <span class="interest-card__meta">
                                <x-icon name="clock" />
                                {{ __('পাঠানো হয়েছে') }} {{ \App\Support\Bengali::date($interest->created_at) }}
                            </span>
                        </div>
                        <div class="interest-card__actions">
                            <a href="{{ route('profiles.show', $target) }}" class="btn btn--outline btn--sm">{{ __('দেখুন') }}</a>
                            <form method="POST" action="{{ route('profiles.interest', $target) }}" onsubmit="return confirm('{{ __('আপনি কি এই আগ্রহ প্রত্যাহার করতে চান?') }}')">
                                @csrf
                                <button type="submit" class="btn btn--danger-soft btn--sm">{{ __('প্রত্যাহার') }}</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    @endif
@endsection
