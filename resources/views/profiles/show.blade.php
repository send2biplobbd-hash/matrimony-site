@extends('layouts.app')

@section('title', __(':name-এর প্রোফাইল', ['name' => $profile->name]).' — '.__('জীবনসঙ্গী'))
@section('meta_description', $profile->name.' — '.$profile->occupation.', '.__($profile->district).'. '.__('বিস্তারিত যাচাইকৃত প্রোফাইল দেখুন।'))

@section('content')
    <section class="profile-section">
        <div class="container">
            <nav class="breadcrumb" aria-label="{{ __('ব্রেডক্রাম্ব') }}">
                <a href="{{ route('home') }}">{{ __('হোম') }}</a>
                <x-icon name="chevron-right" />
                <a href="{{ route('profiles.index') }}">{{ __('পাত্র-পাত্রী') }}</a>
                <x-icon name="chevron-right" />
                <span>{{ $profile->name }}</span>
            </nav>

            <div class="profile-hero-card">
                <div class="profile-photo tone-{{ $profile->tone }}">
                    <div class="profile-photo__badges">
                        @if ($profile->is_featured)
                            <span class="badge badge--gold">{{ __('ফিচার্ড') }}</span>
                        @endif
                        @if ($profile->is_verified)
                            <span class="badge badge--verified">
                                <x-icon name="check-circle" />
                                {{ __('যাচাইকৃত') }}
                            </span>
                        @endif
                    </div>

                    <span class="profile-photo__initial">{{ $profile->initial }}</span>

                    <span class="profile-photo__privacy">
                        <x-icon name="lock" />
                        {{ __('ছবি গোপনীয়তা সুরক্ষিত') }}
                    </span>
                </div>

                <div class="profile-head">
                    <div class="profile-head__top">
                        <div>
                            <h1>{{ $profile->name }}</h1>
                            <span class="profile-head__code">
                                <x-icon name="award" />
                                {{ __('প্রোফাইল আইডি:') }} {{ $profile->profile_code }}
                            </span>
                        </div>
                        <span class="badge badge--soft">{{ __($profile->gender_label) }} · {{ __($profile->marital_label) }}</span>
                    </div>

                    <p class="profile-head__occupation">
                        <x-icon name="briefcase" style="width:16px;height:16px;vertical-align:-2px;color:var(--gold-600);" />
                        {{ $profile->occupation }}
                    </p>
                    <p class="profile-head__education">
                        <x-icon name="graduation-cap" style="width:16px;height:16px;vertical-align:-2px;color:var(--gold-600);" />
                        {{ $profile->education }}
                    </p>

                    <div class="fact-grid">
                        <span class="chip"><x-icon name="calendar" /> {{ \App\Support\Bengali::num($profile->age) }} {{ __('বছর') }}</span>
                        <span class="chip"><x-icon name="user" /> {{ \App\Support\Bengali::height($profile->height_cm) }}</span>
                        <span class="chip"><x-icon name="heart" /> {{ __($profile->marital_label) }}</span>
                        <span class="chip"><x-icon name="sparkles" /> {{ __($profile->religion) }}</span>
                        <span class="chip"><x-icon name="map-pin" /> {{ __($profile->district) }}</span>
                    </div>

                    <div class="profile-actions">
                        @if ($isOwnProfile)
                            <a href="{{ route('dashboard.profile.edit') }}" class="btn btn--primary">
                                <x-icon name="sliders" />
                                {{ __('প্রোফাইল সম্পাদনা করুন') }}
                            </a>
                            <span class="profile-actions__note">
                                <x-icon name="info" />
                                {{ __('এটি আপনার নিজের প্রোফাইল') }}
                            </span>
                        @elseif (auth()->check())
                            <form method="POST" action="{{ route('profiles.interest', $profile) }}">
                                @csrf
                                <button type="submit" class="btn {{ $hasInterest ? 'btn--outline' : 'btn--primary' }}">
                                    <x-icon name="heart" />
                                    {{ $hasInterest ? __('আগ্রহ প্রত্যাহার করুন') : __('আগ্রহ পাঠান') }}
                                </button>
                            </form>
                            <form method="POST" action="{{ route('messages.start', $profile->user) }}">
                                @csrf
                                <button type="submit" class="btn btn--primary">
                                    <x-icon name="message" />
                                    {{ __('বার্তা পাঠান') }}
                                </button>
                            </form>
                            <form method="POST" action="{{ route('calls.start', $profile->user) }}">
                                @csrf
                                <input type="hidden" name="type" value="audio">
                                <button type="submit" class="btn btn--outline" title="{{ __('অডিও কল করুন') }}">
                                    <x-icon name="phone" />
                                    {{ __('অডিও কল') }}
                                </button>
                            </form>
                            <form method="POST" action="{{ route('calls.start', $profile->user) }}">
                                @csrf
                                <input type="hidden" name="type" value="video">
                                <button type="submit" class="btn btn--outline" title="{{ __('ভিডিও কল করুন') }}">
                                    <x-icon name="video" />
                                    {{ __('ভিডিও কল') }}
                                </button>
                            </form>
                            <button type="button" class="btn btn--outline" data-copy-link>
                                <x-icon name="copy" />
                                {{ __('প্রোফাইল শেয়ার') }}
                            </button>
                            <span class="profile-actions__note">
                                <x-icon name="eye" />
                                {{ __(':count বার দেখা হয়েছে', ['count' => \App\Support\Bengali::num(number_format($profile->views))]) }}
                            </span>
                        @else
                            <a href="{{ route('login') }}" class="btn btn--primary">
                                <x-icon name="heart" />
                                {{ __('লগইন করে আগ্রহ পাঠান') }}
                            </a>
                            <a href="{{ route('register') }}" class="btn btn--outline">{{ __('বিনামূল্যে নিবন্ধন') }}</a>
                            <span class="profile-actions__note">
                                <x-icon name="lock" />
                                {{ __('যোগাযোগের তথ্যের জন্য লগইন প্রয়োজন') }}
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="detail-layout">
                <div class="detail-main">
                    <section class="panel">
                        <div class="panel__head">
                            <h2><x-icon name="user" /> {{ __('নিজের সম্পর্কে') }}</h2>
                        </div>
                        <p class="panel__text">
                            {{ $profile->about ?: __('এই সদস্য এখনো নিজের সম্পর্কে বিস্তারিত লেখেননি। আগ্রহ পাঠিয়ে সরাসরি জানতে পারেন।') }}
                        </p>
                    </section>

                    <section class="panel">
                        <div class="panel__head">
                            <h2><x-icon name="graduation-cap" /> {{ __('শিক্ষা ও পেশা') }}</h2>
                        </div>
                        <dl class="info-list">
                            <div class="info-list__row">
                                <dt>{{ __('শিক্ষার স্তর') }}</dt>
                                <dd>{{ __($profile->education_level) }}</dd>
                            </div>
                            <div class="info-list__row">
                                <dt>{{ __('শিক্ষা প্রতিষ্ঠান / বিষয়') }}</dt>
                                <dd>{{ $profile->education }}</dd>
                            </div>
                            <div class="info-list__row">
                                <dt>{{ __('পেশা') }}</dt>
                                <dd>{{ $profile->occupation }}</dd>
                            </div>
                            <div class="info-list__row">
                                <dt>{{ __('মাসিক আয়') }}</dt>
                                <dd>
                                    @auth
                                        {{ \App\Support\Bengali::taka($profile->monthly_income) }}
                                    @else
                                        <span class="text-muted">{{ __('লগইন করলে দেখা যাবে') }}</span>
                                    @endauth
                                </dd>
                            </div>
                        </dl>
                    </section>

                    <section class="panel">
                        <div class="panel__head">
                            <h2><x-icon name="users" /> {{ __('পারিবারিক তথ্য') }}</h2>
                        </div>
                        <p class="panel__text">
                            {{ $profile->family_details ?: __('পারিবারিক বিস্তারিত তথ্য এখনো যোগ করা হয়নি।') }}
                        </p>
                        <dl class="info-list" style="margin-top: 0.7rem;">
                            <div class="info-list__row">
                                <dt>{{ __('পিতার পেশা') }}</dt>
                                <dd>{{ $profile->father_occupation ?: __('উল্লেখ করা হয়নি') }}</dd>
                            </div>
                            <div class="info-list__row">
                                <dt>{{ __('মাতার পেশা') }}</dt>
                                <dd>{{ $profile->mother_occupation ?: __('উল্লেখ করা হয়নি') }}</dd>
                            </div>
                            <div class="info-list__row">
                                <dt>{{ __('ভাই-বোন') }}</dt>
                                <dd>{{ $profile->siblings !== null ? __(':count জন', ['count' => \App\Support\Bengali::num($profile->siblings)]) : __('উল্লেখ করা হয়নি') }}</dd>
                            </div>
                            <div class="info-list__row">
                                <dt>{{ __('স্থায়ী ঠিকানা') }}</dt>
                                <dd>{{ __(':district জেলা, :division বিভাগ', ['district' => __($profile->district), 'division' => __($profile->division)]) }}</dd>
                            </div>
                        </dl>
                    </section>

                    <section class="panel">
                        <div class="panel__head">
                            <h2><x-icon name="heart" /> {{ __('প্রত্যাশিত সঙ্গী') }}</h2>
                        </div>
                        @if ($profile->partner_expectations || $profile->partner_age_min || $profile->partner_education)
                            <dl class="info-list">
                                @if ($profile->partner_age_min || $profile->partner_age_max)
                                    <div class="info-list__row">
                                        <dt>{{ __('সঙ্গীর বয়স') }}</dt>
                                        <dd>
                                            {{ \App\Support\Bengali::num($profile->partner_age_min ?? 18) }}
                                            @if ($profile->partner_age_max)
                                                – {{ \App\Support\Bengali::num($profile->partner_age_max) }}
                                            @endif
                                            {{ __('বছর') }}
                                        </dd>
                                    </div>
                                @endif
                                @if ($profile->partner_education)
                                    <div class="info-list__row">
                                        <dt>{{ __('সঙ্গীর শিক্ষা') }}</dt>
                                        <dd>{{ $profile->partner_education }}</dd>
                                    </div>
                                @endif
                            </dl>
                            @if ($profile->partner_expectations)
                                <p class="panel__text" style="margin-top: 0.9rem;">{{ $profile->partner_expectations }}</p>
                            @endif
                        @else
                            <p class="panel__text">{{ __('বর্তমানে কোনো নির্দিষ্ট প্রত্যাশা উল্লেখ করা হয়নি। সরাসরি যোগাযোগ করে জানতে পারেন।') }}</p>
                        @endif
                    </section>
                </div>

                <aside class="detail-aside">
                    <section class="contact-card">
                        <h3>{{ __('যোগাযোগের তথ্য') }}</h3>
                        <p>{{ __('সদস্যের গোপনীয়তা রক্ষার জন্য যোগাযোগের তথ্য কেবল লগইন করা সদস্যদের জন্য দৃশ্যমান।') }}</p>

                        <div class="contact-line">
                            <x-icon name="phone" />
                            @auth
                                <a href="tel:{{ $profile->phone }}" style="color:#fff;text-decoration:none;">
                                    <strong>{{ \App\Support\Bengali::num($profile->phone) }}</strong>
                                </a>
                            @else
                                <strong class="contact-locked">{{ \App\Support\Bengali::num('০১৭১১') }} ●●●●●●</strong>
                            @endauth
                        </div>

                        <div class="contact-line">
                            <x-icon name="map-pin" />
                            <span>{{ __(':district জেলা, :division বিভাগ', ['district' => __($profile->district), 'division' => __($profile->division)]) }}</span>
                        </div>

                        @auth
                            @if (! $isOwnProfile)
                                <div class="contact-call-actions">
                                    <form method="POST" action="{{ route('calls.start', $profile->user) }}">
                                        @csrf
                                        <input type="hidden" name="type" value="audio">
                                        <button type="submit" class="btn btn--gold btn--block">
                                            <x-icon name="phone" />
                                            {{ __('অডিও কল করুন') }}
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('calls.start', $profile->user) }}">
                                        @csrf
                                        <input type="hidden" name="type" value="video">
                                        <button type="submit" class="btn btn--light btn--block">
                                            <x-icon name="video" />
                                            {{ __('ভিডিও কল করুন') }}
                                        </button>
                                    </form>
                                </div>
                                <p style="margin: 0.7rem 0 0; font-size: 0.72rem; color: rgba(255,255,255,0.55);">
                                    {{ __('যোগাযোগের আগে পরিবারের সাথে আলোচনা করুন এবং নিরাপত্তা পরামর্শ মেনে চলুন।') }}
                                </p>
                            @else
                                <a href="{{ route('dashboard.profile.edit') }}" class="btn btn--gold btn--block">{{ __('প্রোফাইল আপডেট করুন') }}</a>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn btn--light btn--block">{{ __('যোগাযোগের জন্য লগইন করুন') }}</a>
                        @endauth
                    </section>

                    <section class="safety-card">
                        <h3><x-icon name="shield" /> {{ __('নিরাপত্তা পরামর্শ') }}</h3>
                        <ul>
                            <li>{{ __('প্রথম সাক্ষাতে পরিবারের সদস্যকে সাথে রাখুন।') }}</li>
                            <li>{{ __('আর্থিক তথ্য বা পাসওয়ার্ড কারও সাথে শেয়ার করবেন না।') }}</li>
                            <li>{{ __('সন্দেহজনক প্রোফাইল হলে আমাদের সহায়তা টিমকে জানান।') }}</li>
                        </ul>
                    </section>

                    @if ($similarProfiles->isNotEmpty())
                        <section class="panel">
                            <div class="panel__head">
                                <h3><x-icon name="users" /> {{ __('মিলে যেতে পারে এমন প্রোফাইল') }}</h3>
                            </div>
                            <div class="similar-list">
                                @foreach ($similarProfiles as $similar)
                                    <a href="{{ route('profiles.show', $similar) }}" class="similar-item">
                                        <x-avatar :name="$similar->name" :tone="$similar->tone" size="sm" />
                                        <span class="similar-item__info">
                                            <strong>{{ $similar->name }} · {{ \App\Support\Bengali::num($similar->age) }} {{ __('বছর') }}</strong>
                                            <span>{{ $similar->occupation }} · {{ __($similar->district) }}</span>
                                        </span>
                                        <x-icon name="chevron-right" />
                                    </a>
                                @endforeach
                            </div>
                        </section>
                    @endif

                    <section class="safety-card">
                        <h3><x-icon name="alert" /> {{ __('সমস্যা হচ্ছে?') }}</h3>
                        <p style="margin: 0; font-size: 0.8rem; color: var(--muted);">
                            {{ __('এই প্রোফাইল সম্পর্কে অভিযোগ থাকলে') }}
                            <a href="{{ route('contact') }}">{{ __('আমাদের জানান') }}</a> — {{ __('আমরা দ্রুত ব্যবস্থা নেব।') }}
                        </p>
                    </section>
                </aside>
            </div>
        </div>
    </section>
@endsection
