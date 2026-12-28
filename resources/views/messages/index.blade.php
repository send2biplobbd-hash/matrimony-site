@extends('layouts.dashboard')

@section('title', __('বার্তা').' — '.__('জীবনসঙ্গী'))

@section('dashboard')
    <div class="dash-header">
        <div>
            <h1>{{ __('বার্তা') }}</h1>
            <p>{{ __('পছন্দের সদস্যের সাথে সরাসরি বার্তা, অডিও কল ও ভিডিও কলে কথা বলুন।') }}</p>
        </div>
        <a href="{{ route('profiles.index') }}" class="btn btn--outline btn--sm">
            <x-icon name="search" />
            {{ __('নতুন সদস্য খুঁজুন') }}
        </a>
    </div>

    @if ($conversations->isEmpty())
        <div class="chat-empty-state">
            <span class="chat-empty-state__icon"><x-icon name="message" /></span>
            <h2>{{ __('এখনো কোনো বার্তা নেই') }}</h2>
            <p>{{ __('পাত্র-পাত্রীর প্রোফাইল থেকে “বার্তা পাঠান” বাটনে ক্লিক করে কথোপকথন শুরু করুন।') }}</p>
            <a href="{{ route('profiles.index') }}" class="btn btn--primary">
                <x-icon name="users" />
                {{ __('প্রোফাইল ব্রাউজ করুন') }}
            </a>
        </div>
    @else
        <div class="conversation-list">
            @foreach ($conversations as $conversation)
                @php
                    $peer = $conversation->otherUser(auth()->user());
                    $last = $conversation->latestMessage;
                @endphp
                <a href="{{ route('messages.show', $conversation) }}"
                   class="conversation-card {{ $conversation->unread_count > 0 ? 'is-unread' : '' }}">
                    <x-avatar :name="$peer->name" :tone="$peer->id % 6" size="lg" />

                    <div class="conversation-card__body">
                        <div class="conversation-card__top">
                            <strong>{{ $peer->name }}</strong>
                            @if ($last)
                                <span>{{ $last->created_at->isToday() ? \App\Support\Bengali::time($last->created_at) : \App\Support\Bengali::date($last->created_at) }}</span>
                            @endif
                        </div>
                        <span class="conversation-card__code">{{ $peer->profile?->profile_code ?? __('সদস্য') }}</span>
                        <p>{{ $last ? \Illuminate\Support\Str::limit($last->body, 70) : __('এখনো কোনো বার্তা নেই') }}</p>
                    </div>

                    @if ($conversation->unread_count > 0)
                        <span class="conversation-card__badge" aria-label="{{ __('অপঠিত বার্তা') }}">
                            {{ \App\Support\Bengali::num($conversation->unread_count) }}
                        </span>
                    @else
                        <span class="conversation-card__arrow"><x-icon name="chevron-right" /></span>
                    @endif
                </a>
            @endforeach
        </div>
    @endif
@endsection
