@extends('layouts.call')

@section('title', __($call->typeLabel()).' — '.__('জীবনসঙ্গী'))

@section('content')
    <div class="call-screen call-screen--{{ $call->type }}"
         data-call
         data-call-id="{{ $call->id }}"
         data-type="{{ $call->type }}"
         data-locale="{{ app()->getLocale() }}"
         data-is-caller="{{ $isCaller ? '1' : '0' }}"
         data-signal-url="{{ route('calls.signal', $call) }}"
         data-poll-url="{{ route('calls.poll', $call) }}"
         data-end-url="{{ route('calls.end', $call) }}"
         data-back-url="{{ route('messages.show', $call->conversation_id) }}"
         data-peer-name="{{ $peer->name }}"
         data-csrf="{{ csrf_token() }}">

        <div class="call-stage">
            <video class="call-remote" data-call-remote autoplay playsinline></video>

            @if ($call->type === 'video')
                <video class="call-local" data-call-local autoplay playsinline muted></video>
            @endif

            <div class="call-placeholder" data-call-placeholder>
                <x-avatar :name="$peer->name" :tone="$peer->id % 6" size="lg" />
                <h1>{{ $peer->name }}</h1>
                <p>{{ $peer->profile?->profile_code ?? __('সদস্য') }}</p>
                <span class="call-status" data-call-status>
                    {{ $isCaller ? __('রিং হচ্ছে…') : __('কল সংযুক্ত হচ্ছে…') }}
                </span>
            </div>

            <div class="call-topbar">
                <span class="call-badge">
                    <x-icon :name="$call->type === 'video' ? 'video' : 'phone'" />
                    {{ __($call->typeLabel()) }}
                </span>
                <span class="call-timer" data-call-timer>{{ \App\Support\Bengali::num('00:00') }}</span>
                <span class="call-secure">
                    <x-icon name="lock" />
                    {{ __('সুরক্ষিত') }}
                </span>
            </div>

            <div class="call-controls">
                <button type="button" class="call-control" data-call-mute aria-pressed="false">
                    <x-icon name="mic" />
                    <span>{{ __('মিউট') }}</span>
                </button>

                @if ($call->type === 'video')
                    <button type="button" class="call-control" data-call-camera aria-pressed="false">
                        <x-icon name="video" />
                        <span>{{ __('ক্যামেরা') }}</span>
                    </button>
                @endif

                <button type="button" class="call-control call-control--end" data-call-end>
                    <x-icon name="phone-off" />
                    <span>{{ __('শেষ') }}</span>
                </button>
            </div>

            <p class="call-hint">
                <x-icon name="info" />
                {{ __('মাইক ও ক্যামেরার অনুমতি দিন। কলটি ব্রাউজারের মাধ্যমে সরাসরি সংযুক্ত হয়।') }}
            </p>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/call.js') }}" defer></script>
@endpush
