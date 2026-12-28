@extends('layouts.app')

@section('title', __('পাত্র-পাত্রী খুঁজুন').' — '.__('জীবনসঙ্গী'))
@section('meta_description', __('জেলা, বয়স, শিক্ষা, ধর্ম ও বৈবাহিক অবস্থা অনুযায়ী যাচাইকৃত পাত্র-পাত্রীর প্রোফাইল খুঁজুন।'))

@section('content')
    <section class="page-hero">
        <div class="container">
            <nav class="breadcrumb" aria-label="{{ __('ব্রেডক্রাম্ব') }}">
                <a href="{{ route('home') }}">{{ __('হোম') }}</a>
                <x-icon name="chevron-right" />
                <span>{{ __('পাত্র-পাত্রী') }}</span>
            </nav>
            <span class="eyebrow">{{ __('যাচাইকৃত প্রোফাইল') }}</span>
            <h1>{{ __('আপনার পছন্দের পাত্র-পাত্রী খুঁজুন') }}</h1>
            <p>{{ __('জেলা, বয়স, শিক্ষা, ধর্ম ও বৈবাহিক অবস্থা অনুযায়ী প্রোফাইল ফিল্টার করুন। প্রতিটি প্রোফাইল যাচাই করা হয়েছে।') }}</p>
        </div>
    </section>

    <section class="browse-section">
        <div class="container">
            <div class="browse-layout">
                <aside>
                    <form class="filters" method="GET" action="{{ route('profiles.index') }}">
                        <div class="filters__head">
                            <h2>{{ __('ফিল্টার') }}</h2>
                            <a href="{{ route('profiles.index') }}" class="filters__reset">{{ __('সব রিসেট') }}</a>
                        </div>

                        <div class="filters__group">
                            <label class="filters__label" for="filter-q">{{ __('কী খুঁজছেন?') }}</label>
                            <input id="filter-q" type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="{{ __('নাম, পেশা বা জেলা') }}">
                        </div>

                        <div class="filters__group">
                            <span class="filters__label">{{ __('প্রোফাইল ধরন') }}</span>
                            <div class="gender-chips">
                                <label>
                                    <input type="radio" name="gender" value="" @checked(empty($filters['gender']))>
                                    {{ __('সবাই') }}
                                </label>
                                <label>
                                    <input type="radio" name="gender" value="male" @checked(($filters['gender'] ?? '') === 'male')>
                                    {{ __('পাত্র') }}
                                </label>
                                <label>
                                    <input type="radio" name="gender" value="female" @checked(($filters['gender'] ?? '') === 'female')>
                                    {{ __('পাত্রী') }}
                                </label>
                            </div>
                        </div>

                        <div class="filters__group">
                            <label class="filters__label" for="filter-district">{{ __('জেলা') }}</label>
                            <select id="filter-district" name="district">
                                <option value="">{{ __('সব জেলা') }}</option>
                                @foreach (config('matrimony.divisions') as $division => $districts)
                                    <optgroup label="{{ __($division) }} {{ __('বিভাগ') }}">
                                        @foreach ($districts as $district)
                                            <option value="{{ $district }}" @selected(($filters['district'] ?? '') === $district)>{{ __($district) }}</option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                        </div>

                        <div class="filters__group filters__row">
                            <span class="filters__label">{{ __('বয়স (বছর)') }}</span>
                            <select name="age_min" aria-label="{{ __('সর্বনিম্ন বয়স') }}">
                                <option value="">{{ __('সর্বনিম্ন') }}</option>
                                @for ($age = 18; $age <= 65; $age++)
                                    <option value="{{ $age }}" @selected((string) ($filters['age_min'] ?? '') === (string) $age)>{{ \App\Support\Bengali::num($age) }}</option>
                                @endfor
                            </select>
                            <select name="age_max" aria-label="{{ __('সর্বোচ্চ বয়স') }}">
                                <option value="">{{ __('সর্বোচ্চ') }}</option>
                                @for ($age = 18; $age <= 65; $age++)
                                    <option value="{{ $age }}" @selected((string) ($filters['age_max'] ?? '') === (string) $age)>{{ \App\Support\Bengali::num($age) }}</option>
                                @endfor
                            </select>
                        </div>

                        <div class="filters__group">
                            <label class="filters__label" for="filter-religion">{{ __('ধর্ম') }}</label>
                            <select id="filter-religion" name="religion">
                                <option value="">{{ __('সব ধর্ম') }}</option>
                                @foreach (config('matrimony.religions') as $religion)
                                    <option value="{{ $religion }}" @selected(($filters['religion'] ?? '') === $religion)>{{ __($religion) }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="filters__group">
                            <label class="filters__label" for="filter-marital">{{ __('বৈবাহিক অবস্থা') }}</label>
                            <select id="filter-marital" name="marital_status">
                                <option value="">{{ __('সব') }}</option>
                                @foreach (config('matrimony.marital_statuses') as $value => $label)
                                    <option value="{{ $value }}" @selected(($filters['marital_status'] ?? '') === $value)>{{ __($label) }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="filters__group">
                            <label class="filters__label" for="filter-education">{{ __('শিক্ষার স্তর') }}</label>
                            <select id="filter-education" name="education_level">
                                <option value="">{{ __('সব স্তর') }}</option>
                                @foreach (config('matrimony.education_levels') as $level)
                                    <option value="{{ $level }}" @selected(($filters['education_level'] ?? '') === $level)>{{ __($level) }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="filters__group filters__row">
                            <span class="filters__label">{{ __('উচ্চতা (সে.মি.)') }}</span>
                            <select name="height_min" aria-label="{{ __('সর্বনিম্ন উচ্চতা') }}">
                                <option value="">{{ __('সর্বনিম্ন') }}</option>
                                @for ($height = 140; $height <= 200; $height++)
                                    <option value="{{ $height }}" @selected((string) ($filters['height_min'] ?? '') === (string) $height)>{{ \App\Support\Bengali::num($height) }}</option>
                                @endfor
                            </select>
                            <select name="height_max" aria-label="{{ __('সর্বোচ্চ উচ্চতা') }}">
                                <option value="">{{ __('সর্বোচ্চ') }}</option>
                                @for ($height = 140; $height <= 200; $height++)
                                    <option value="{{ $height }}" @selected((string) ($filters['height_max'] ?? '') === (string) $height)>{{ \App\Support\Bengali::num($height) }}</option>
                                @endfor
                            </select>
                        </div>

                        <div class="filters__actions">
                            <button type="submit" class="btn btn--primary btn--block">{{ __('ফলাফল দেখুন') }}</button>
                            <a href="{{ route('profiles.index') }}" class="btn btn--outline btn--block">{{ __('ফিল্টার মুছুন') }}</a>
                        </div>
                    </form>
                </aside>

                <div>
                    @php
                        $activeFilters = [];

                        if (filled($filters['q'] ?? null)) {
                            $activeFilters[] = ['label' => __('খোঁজ: :q', ['q' => $filters['q']]), 'keys' => ['q']];
                        }

                        if (filled($filters['gender'] ?? null)) {
                            $activeFilters[] = ['label' => __(config('matrimony.genders.'.$filters['gender'], $filters['gender'])), 'keys' => ['gender']];
                        }

                        if (filled($filters['district'] ?? null)) {
                            $activeFilters[] = ['label' => __($filters['district']), 'keys' => ['district']];
                        }

                        if (filled($filters['religion'] ?? null)) {
                            $activeFilters[] = ['label' => __($filters['religion']), 'keys' => ['religion']];
                        }

                        if (filled($filters['marital_status'] ?? null)) {
                            $activeFilters[] = ['label' => __(config('matrimony.marital_statuses.'.$filters['marital_status'], $filters['marital_status'])), 'keys' => ['marital_status']];
                        }

                        if (filled($filters['education_level'] ?? null)) {
                            $activeFilters[] = ['label' => __($filters['education_level']), 'keys' => ['education_level']];
                        }

                        if (filled($filters['age_min'] ?? null) || filled($filters['age_max'] ?? null)) {
                            $ageLabel = filled($filters['age_max'] ?? null)
                                ? __(':min–:max বছর', ['min' => \App\Support\Bengali::num($filters['age_min'] ?? 18), 'max' => \App\Support\Bengali::num($filters['age_max'])])
                                : __(':min+ বছর', ['min' => \App\Support\Bengali::num($filters['age_min'])]);
                            $activeFilters[] = ['label' => __('বয়স: :age', ['age' => $ageLabel]), 'keys' => ['age_min', 'age_max', 'age_range']];
                        }

                        if (filled($filters['height_min'] ?? null) || filled($filters['height_max'] ?? null)) {
                            $heightLabel = __(':min–:max সে.মি.', ['min' => \App\Support\Bengali::num($filters['height_min'] ?? 140), 'max' => \App\Support\Bengali::num($filters['height_max'] ?? 200)]);
                            $activeFilters[] = ['label' => __('উচ্চতা: :height', ['height' => $heightLabel]), 'keys' => ['height_min', 'height_max']];
                        }
                    @endphp

                    <div class="results-toolbar">
                        <p class="results-toolbar__count">
                            {{ __('মোট') }} <strong>{{ \App\Support\Bengali::num(number_format($profiles->total())) }}</strong> {{ __('টি প্রোফাইল পাওয়া গেছে') }}
                        </p>

                        <div class="results-toolbar__actions">
                            <button type="button" class="btn btn--outline btn--sm filters-toggle" data-filters-toggle aria-expanded="false">
                                <x-icon name="filter" />
                                <span>{{ __('ফিল্টার') }}</span>
                            </button>

                            <form method="GET" action="{{ route('profiles.index') }}">
                                @foreach (request()->except(['sort', 'page']) as $key => $value)
                                    @if (is_scalar($value) && filled($value))
                                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                                    @endif
                                @endforeach
                                <select name="sort" class="sort-select" data-auto-submit aria-label="{{ __('প্রোফাইল সাজান') }}">
                                    <option value="latest" @selected($sort === 'latest' || $sort === '')>{{ __('নতুন আগে') }}</option>
                                    <option value="age_asc" @selected($sort === 'age_asc')>{{ __('কম বয়স আগে') }}</option>
                                    <option value="age_desc" @selected($sort === 'age_desc')>{{ __('বেশি বয়স আগে') }}</option>
                                    <option value="popular" @selected($sort === 'popular')>{{ __('জনপ্রিয় প্রথমে') }}</option>
                                </select>
                            </form>
                        </div>
                    </div>

                    @if (count($activeFilters) > 0)
                        <div class="active-filters">
                            @foreach ($activeFilters as $filter)
                                <a class="active-filters__chip" href="{{ route('profiles.index', request()->except([...$filter['keys'], 'page'])) }}">
                                    {{ $filter['label'] }}
                                    <x-icon name="x" />
                                </a>
                            @endforeach
                        </div>
                    @endif

                    @if ($profiles->isEmpty())
                        <div class="empty-state">
                            <span class="empty-state__icon"><x-icon name="search" /></span>
                            <h3>{{ __('কোনো প্রোফাইল পাওয়া যায়নি') }}</h3>
                            <p>{{ __('আপনার ফিল্টার অনুযায়ী কোনো প্রোফাইল নেই। কিছু ফিল্টার বদলে আবার চেষ্টা করুন অথবা সব ফিল্টার মুছে দিন।') }}</p>
                            <a href="{{ route('profiles.index') }}" class="btn btn--primary btn--sm">{{ __('সব প্রোফাইল দেখুন') }}</a>
                        </div>
                    @else
                        <div class="profile-grid profile-grid--2">
                            @foreach ($profiles as $profile)
                                <x-profile-card :profile="$profile" :interested="in_array($profile->id, $interestedProfileIds, true)" />
                            @endforeach
                        </div>

                        {{ $profiles->links('pagination.site') }}
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
