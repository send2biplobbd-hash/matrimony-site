@extends('layouts.app')

@section('title', __('লগইন').' — '.__('জীবনসঙ্গী'))
@section('meta_description', __('আপনার জীবনসঙ্গী অ্যাকাউন্টে লগইন করুন এবং আগ্রহ ও ম্যাচ দেখুন।'))

@section('content')
    <section class="auth-section">
        <div class="container">
            <div class="auth-layout">
                <aside class="auth-aside">
                    <div>
                        <span class="auth-aside__eyebrow">{{ __('স্বাগতম ফিরে') }}</span>
                        <h2>{{ __('আপনার পছন্দের মানুষটি হয়তো অপেক্ষা করছেন') }}</h2>
                        <p>{{ __('লগইন করে আপনার পাঠানো আগ্রহ, নতুন ম্যাচ ও প্রোফাইল ভিজিটর দেখুন।') }}</p>
                    </div>

                    <ul class="auth-benefits">
                        <li>
                            <span class="check"><x-icon name="check" /></span>
                            {{ __('যাচাইকৃত প্রোফাইলে নিরাপদ ও সম্মানজনক যোগাযোগ') }}
                        </li>
                        <li>
                            <span class="check"><x-icon name="check" /></span>
                            {{ __('আপনার তথ্য ও ছবি সম্পূর্ণ নিয়ন্ত্রণে') }}
                        </li>
                        <li>
                            <span class="check"><x-icon name="check" /></span>
                            {{ __('পরিবারভিত্তিক সিদ্ধান্তের জন্য বিস্তারিত তথ্য') }}
                        </li>
                    </ul>
                </aside>

                <div class="auth-card">
                    <div class="auth-card__head">
                        <h1>{{ __('লগইন করুন') }}</h1>
                        <p>{{ __('আপনার অ্যাকাউন্টে প্রবেশ করতে ইমেইল ও পাসওয়ার্ড দিন।') }}</p>
                    </div>

                    <form method="POST" action="{{ route('login') }}" class="form-grid form-grid--auth">
                        @csrf

                        <div class="form-group {{ $errors->has('email') ? 'has-error' : '' }}">
                            <label for="email">{{ __('ইমেইল ঠিকানা') }}</label>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" autocomplete="email" required autofocus>
                            @error('email')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group {{ $errors->has('password') ? 'has-error' : '' }}">
                            <label for="password">{{ __('পাসওয়ার্ড') }}</label>
                            <div class="input-wrap">
                                <input id="password" type="password" name="password" placeholder="••••••••" autocomplete="current-password" required>
                                <button type="button" class="toggle-password" data-toggle-password="password" aria-label="{{ __('পাসওয়ার্ড দেখুন') }}">
                                    <x-icon name="eye" />
                                </button>
                            </div>
                            @error('password')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.8rem; flex-wrap: wrap;">
                            <label class="checkbox-row">
                                <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                                {{ __('আমাকে মনে রাখুন') }}
                            </label>
                            <a href="{{ route('contact') }}" style="font-size: 0.79rem; font-weight: 600; text-decoration: none;">{{ __('পাসওয়ার্ডে সমস্যা?') }}</a>
                        </div>

                        <div>
                            <button type="submit" class="btn btn--primary btn--block">
                                {{ __('লগইন করুন') }}
                                <x-icon name="arrow-right" />
                            </button>
                        </div>
                    </form>

                    <p class="auth-card__foot">
                        {{ __('নতুন সদস্য?') }} <a href="{{ route('register') }}">{{ __('বিনামূল্যে নিবন্ধন করুন') }}</a>
                    </p>

                    <div class="demo-access">
                        <strong>{{ __('ডেমো অ্যাক্সেস:') }}</strong> {{ __('ইমেইল') }} <code>demo@jibonsongi.test</code>, {{ __('পাসওয়ার্ড') }} <code>password</code>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
