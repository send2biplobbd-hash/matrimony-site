@extends('layouts.dashboard')

@section('title', __(':name-এর সাথে বার্তা', ['name' => $peer->name]).' — '.__('জীবনসঙ্গী'))

@section('dashboard')
    <div class="chat-shell"
         data-chat-thread
         data-locale="{{ app()->getLocale() }}"
         data-poll-url="{{ route('messages.poll', $conversation) }}"
         data-send-url="{{ route('messages.store', $conversation) }}"
         data-self-id="{{ auth()->id() }}"
         data-last-id="{{ $messages->last()?->id ?? 0 }}">

        <header class="chat-head">
            <a href="{{ route('messages.index') }}" class="chat-head__back" aria-label="{{ __('বার্তা তালিকায় ফিরুন') }}">
                <x-icon name="arrow-left" />
            </a>

            <x-avatar :name="$peer->name" :tone="$peer->id % 6" size="sm" />

            <div class="chat-head__info">
                <strong>{{ $peer->name }}</strong>
                <span>{{ $peer->profile?->profile_code ?? __('সদস্য') }} · {{ $peer->profile ? __($peer->profile->district) : __('বাংলাদেশ') }}</span>
            </div>

            <div class="chat-head__actions">
                <form method="POST" action="{{ route('calls.start', $peer) }}">
                    @csrf
                    <input type="hidden" name="type" value="audio">
                    <button type="submit" class="chat-call-btn" title="{{ __('অডিও কল করুন') }}" aria-label="{{ __('অডিও কল করুন') }}">
                        <x-icon name="phone" />
                    </button>
                </form>
                <form method="POST" action="{{ route('calls.start', $peer) }}">
                    @csrf
                    <input type="hidden" name="type" value="video">
                    <button type="submit" class="chat-call-btn chat-call-btn--video" title="{{ __('ভিডিও কল করুন') }}" aria-label="{{ __('ভিডিও কল করুন') }}">
                        <x-icon name="video" />
                    </button>
                </form>
            </div>
        </header>

        <div class="chat-stream" data-chat-stream aria-live="polite" aria-label="{{ __('বার্তার তালিকা') }}">
            @if ($messages->isEmpty())
                <div class="chat-stream__empty" data-chat-empty>
                    {{ __('প্রথম বার্তাটি আপনিই পাঠান। ভদ্র ও সম্মানজনক ভাষায় কথা শুরু করুন।') }}
                </div>
            @endif

            @foreach ($messages as $message)
                <article class="chat-bubble {{ $message->sender_id === auth()->id() ? 'chat-bubble--mine' : '' }}"
                         data-message-id="{{ $message->id }}">
                    <p>{{ $message->body }}</p>
                    <span>{{ \App\Support\Bengali::time($message->created_at) }}</span>
                </article>
            @endforeach
        </div>

        <form class="chat-composer" data-chat-form action="{{ route('messages.store', $conversation) }}" method="POST">
            @csrf
            <textarea name="body" rows="1" maxlength="2000" placeholder="{{ __('বার্তা লিখুন…') }}" aria-label="{{ __('বার্তা') }}" required></textarea>
            <button type="submit" class="btn btn--primary">
                <x-icon name="send" />
                <span>{{ __('পাঠান') }}</span>
            </button>
        </form>

        <p class="chat-note">
            <x-icon name="shield" />
            {{ __('ব্যক্তিগত তথ্য শেয়ার করার আগে সতর্ক থাকুন। প্ল্যাটফর্মের বাইরে লেনদেন করবেন না।') }}
        </p>
    </div>
@endsection
