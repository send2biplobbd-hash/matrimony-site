@extends('layouts.app')

@section('title', __('বিনামূল্যে নিবন্ধন').' — '.__('জীবনসঙ্গী'))
@section('meta_description', __('বিনামূল্যে প্রোফাইল তৈরি করুন এবং যাচাইকৃত পাত্র-পাত্রীর সাথে পরিচয় শুরু করুন।'))

@section('content')
    <section class="auth-section">
        <div class="container">
            <div class="auth-layout">
                <aside class="auth-aside">
                    <div>
                        <span class="auth-aside__eyebrow">{{ __('শুরু হোক নতুন অধ্যায়') }}</span>
                        <h2>{{ __('আপনার জীবনসঙ্গী খোঁজার যাত্রা আজই শুরু করুন') }}</h2>
                        <p>{{ __('বিনামূল্যে প্রোফাইল তৈরি করুন। বিস্তারিত তথ্য দিলে পরিবারভিত্তিক সঠিক মিল খুঁজে পাওয়া সহজ হয়।') }}</p>
                    </div>

                    <ul class="auth-benefits">
                        <li><span class="check"><x-icon name="check" /></span> {{ __('সম্পূর্ণ বিনামূল্যে প্রোফাইল তৈরি') }}</li>
                        <li><span class="check"><x-icon name="check" /></span> {{ __('ছবি ও যোগাযোগের তথ্য নিয়ন্ত্রিত') }}</li>
                        <li><span class="check"><x-icon name="check" /></span> {{ __('যাচাইকৃত সদস্যদের সাথে নিরাপদ যোগাযোগ') }}</li>
                        <li><span class="check"><x-icon name="check" /></span> {{ __('৬৪ জেলার প্রোফাইল সহজে খুঁজুন') }}</li>
                    </ul>
                </aside>

                <div class="auth-card">
                    <div class="auth-card__head">
                        <h1>{{ __('বিনামূল্যে নিবন্ধন') }}</h1>
                        <p>{{ __('মাত্র কয়েক মিনিটে প্রোফাইল তৈরি করুন। আপনার তথ্য সুরক্ষিত থাকবে।') }}</p>
                    </div>

                    <form method="POST" action="{{ route('register') }}" class="form-grid">
                        @csrf

                        <div class="form-group span-2 {{ $errors->has('name') ? 'has-error' : '' }}">
                            <label for="name">{{ __('পূর্ণ নাম') }}</label>
                            <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="{{ __('আপনার পূর্ণ নাম') }}" autocomplete="name" required autofocus>
                            @error('name')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group {{ $errors->has('email') ? 'has-error' : '' }}">
                            <label for="email">{{ __('ইমেইল ঠিকানা') }}</label>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" autocomplete="email" required>
                            @error('email')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group {{ $errors->has('phone') ? 'has-error' : '' }}">
                            <label for="phone">{{ __('মোবাইল নম্বর') }}</label>
                            <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" placeholder="01XXXXXXXXX" inputmode="numeric" autocomplete="tel" required>
                            @error('phone')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group {{ $errors->has('password') ? 'has-error' : '' }}">
                            <label for="password">{{ __('পাসওয়ার্ড') }}</label>
                            <div class="input-wrap">
                                <input id="password" type="password" name="password" placeholder="{{ __('কমপক্ষে ৮ অক্ষর') }}" autocomplete="new-password" required>
                                <button type="button" class="toggle-password" data-toggle-password="password" aria-label="{{ __('পাসওয়ার্ড দেখুন') }}">
                                    <x-icon name="eye" />
                                </button>
                            </div>
                            @error('password')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="password_confirmation">{{ __('পাসওয়ার্ড নিশ্চিত করুন') }}</label>
                            <div class="input-wrap">
                                <input id="password_confirmation" type="password" name="password_confirmation" placeholder="{{ __('আবার লিখুন') }}" autocomplete="new-password" required>
                                <button type="button" class="toggle-password" data-toggle-password="password_confirmation" aria-label="{{ __('পাসওয়ার্ড দেখুন') }}">
                                    <x-icon name="eye" />
                                </button>
                            </div>
                        </div>

                        <div class="form-group span-2 {{ $errors->has('gender') ? 'has-error' : '' }}">
                            <span class="form-label">{{ __('আপনি পাত্র না পাত্রী?') }}</span>
                            <div class="radio-cards">
                                <label>
                                    <input type="radio" name="gender" value="male" @checked(old('gender') === 'male')>
                                    <span class="dot"></span>
                                    {{ __('পাত্র') }}
                                </label>
                                <label>
                                    <input type="radio" name="gender" value="female" @checked(old('gender') === 'female')>
                                    <span class="dot"></span>
                                    {{ __('পাত্রী') }}
                                </label>
                            </div>
                            @error('gender')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group {{ $errors->has('date_of_birth') ? 'has-error' : '' }}">
                            <label for="date_of_birth">{{ __('জন্ম তারিখ') }}</label>
                            <input id="date_of_birth" type="date" name="date_of_birth" value="{{ old('date_of_birth') }}" min="{{ now()->subYears(80)->format('Y-m-d') }}" max="{{ now()->subYears(18)->format('Y-m-d') }}" required>
                            <p class="form-hint">{{ __('নিবন্ধনের জন্য কমপক্ষে ১৮ বছর বয়স প্রয়োজন।') }}</p>
                            @error('date_of_birth')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group {{ $errors->has('marital_status') ? 'has-error' : '' }}">
                            <label for="marital_status">{{ __('বৈবাহিক অবস্থা') }}</label>
                            <select id="marital_status" name="marital_status" required>
                                @foreach (config('matrimony.marital_statuses') as $value => $label)
                                    <option value="{{ $value }}" @selected(old('marital_status', 'unmarried') === $value)>{{ __($label) }}</option>
                                @endforeach
                            </select>
                            @error('marital_status')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group {{ $errors->has('religion') ? 'has-error' : '' }}">
                            <label for="religion">{{ __('ধর্ম') }}</label>
                            <select id="religion" name="religion" required>
                                <option value="">{{ __('নির্বাচন করুন') }}</option>
                                @foreach (config('matrimony.religions') as $religion)
                                    <option value="{{ $religion }}" @selected(old('religion') === $religion)>{{ __($religion) }}</option>
                                @endforeach
                            </select>
                            @error('religion')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group {{ $errors->has('district') ? 'has-error' : '' }}">
                            <label for="district">{{ __('জেলা') }}</label>
                            <select id="district" name="district" required>
                                <option value="">{{ __('জেলা নির্বাচন করুন') }}</option>
                                @foreach (config('matrimony.divisions') as $division => $districts)
                                    <optgroup label="{{ __($division) }} {{ __('বিভাগ') }}">
                                        @foreach ($districts as $district)
                                            <option value="{{ $district }}" @selected(old('district') === $district)>{{ __($district) }}</option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                            @error('district')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group {{ $errors->has('height_cm') ? 'has-error' : '' }}">
                            <label for="height_cm">{{ __('উচ্চতা (সে.মি.)') }}</label>
                            <input id="height_cm" type="number" name="height_cm" value="{{ old('height_cm') }}" min="130" max="210" placeholder="{{ __('যেমন: ১৬৫') }}" required>
                            @error('height_cm')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group {{ $errors->has('education_level') ? 'has-error' : '' }}">
                            <label for="education_level">{{ __('শিক্ষার স্তর') }}</label>
                            <select id="education_level" name="education_level" required>
                                <option value="">{{ __('নির্বাচন করুন') }}</option>
                                @foreach (config('matrimony.education_levels') as $level)
                                    <option value="{{ $level }}" @selected(old('education_level') === $level)>{{ __($level) }}</option>
                                @endforeach
                            </select>
                            @error('education_level')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group span-2 {{ $errors->has('education') ? 'has-error' : '' }}">
                            <label for="education">{{ __('শিক্ষা প্রতিষ্ঠান ও বিষয়') }}</label>
                            <input id="education" type="text" name="education" value="{{ old('education') }}" placeholder="{{ __('যেমন: বিবিএ, ঢাকা বিশ্ববিদ্যালয়') }}" required>
                            @error('education')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group {{ $errors->has('occupation') ? 'has-error' : '' }}">
                            <label for="occupation">{{ __('পেশা') }}</label>
                            <input id="occupation" type="text" name="occupation" value="{{ old('occupation') }}" placeholder="{{ __('যেমন: সফটওয়্যার ইঞ্জিনিয়ার') }}" required>
                            @error('occupation')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group {{ $errors->has('monthly_income') ? 'has-error' : '' }}">
                            <label for="monthly_income">{{ __('মাসিক আয় (টাকা)') }} <span class="optional">{{ __('ঐচ্ছিক') }}</span></label>
                            <input id="monthly_income" type="number" name="monthly_income" value="{{ old('monthly_income') }}" min="0" step="1000" placeholder="{{ __('যেমন: ৫০০০০') }}">
                            @error('monthly_income')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group span-2 {{ $errors->has('about') ? 'has-error' : '' }}">
                            <label for="about">{{ __('নিজের সম্পর্কে') }} <span class="optional">{{ __('ঐচ্ছিক') }}</span></label>
                            <textarea id="about" name="about" placeholder="{{ __('আপনার ব্যক্তিত্ব, আগ্রহ, পরিবার ও জীবনের প্রত্যাশা সম্পর্কে লিখুন...') }}">{{ old('about') }}</textarea>
                            @error('about')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="span-2">
                            <label class="checkbox-row {{ $errors->has('terms') ? 'has-error' : '' }}">
                                <input type="checkbox" name="terms" value="1" @checked(old('terms')) required>
                                <span>
                                    {{ __('আমি') }} <a href="{{ route('terms') }}" target="_blank">{{ __('শর্তাবলি') }}</a> {{ __('ও') }}
                                    <a href="{{ route('privacy') }}" target="_blank">{{ __('গোপনীয়তা নীতি') }}</a>
                                    {{ __('পড়েছি এবং সম্মতি দিচ্ছি।') }}
                                </span>
                            </label>
                            @error('terms')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="span-2">
                            <button type="submit" class="btn btn--primary btn--block">
                                {{ __('প্রোফাইল তৈরি করুন') }}
                                <x-icon name="arrow-right" />
                            </button>
                            <p class="form-hint" style="margin-top: 0.6rem; text-align: center;">
                                {{ __('ইতিমধ্যে অ্যাকাউন্ট আছে?') }} <a href="{{ route('login') }}" style="font-weight: 600;">{{ __('লগইন করুন') }}</a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
