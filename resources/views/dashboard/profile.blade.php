@extends('layouts.dashboard')

@section('title', __('আমার প্রোফাইল').' — '.__('জীবনসঙ্গী'))

@section('dashboard')
    <div class="dash-header">
        <div>
            <h1>{{ __('আমার প্রোফাইল') }}</h1>
            <p>{{ __('প্রোফাইল যত বিস্তারিত, উপযুক্ত মিল পাওয়ার সম্ভাবনা তত বেশি। তথ্য সেভ করলে সাথে সাথে আপডেট হবে।') }}</p>
        </div>
        <span class="badge badge--gold">
            <x-icon name="award" />
            {{ \App\Support\Bengali::num($profile->completeness()) }}% {{ __('সম্পূর্ণ') }}
        </span>
    </div>

    <form method="POST" action="{{ route('dashboard.profile.update') }}" class="profile-form">
        @csrf
        @method('PATCH')

        <section class="form-section">
            <div class="form-section__head">
                <span class="form-section__num">{{ \App\Support\Bengali::num(1) }}</span>
                <div>
                    <h2>{{ __('ব্যক্তিগত তথ্য') }}</h2>
                    <p>{{ __('আপনার মৌলিক পরিচয় ও ব্যক্তিগত বিবরণ।') }}</p>
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group {{ $errors->has('name') ? 'has-error' : '' }}">
                    <label for="name">{{ __('পূর্ণ নাম') }}</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $profile->name) }}" required>
                    @error('name')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group {{ $errors->has('phone') ? 'has-error' : '' }}">
                    <label for="phone">{{ __('মোবাইল নম্বর') }}</label>
                    <input id="phone" type="tel" name="phone" value="{{ old('phone', $profile->phone) }}" placeholder="01XXXXXXXXX" inputmode="numeric" required>
                    <p class="form-hint">{{ __('এই নম্বরটি শুধু আপনার সম্মতিতেই অন্য সদস্যরা দেখতে পাবেন।') }}</p>
                    @error('phone')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group span-2 {{ $errors->has('gender') ? 'has-error' : '' }}">
                    <span class="form-label">{{ __('আপনি পাত্র না পাত্রী?') }}</span>
                    <div class="radio-cards">
                        @foreach (config('matrimony.genders') as $value => $label)
                            <label>
                                <input type="radio" name="gender" value="{{ $value }}" @checked(old('gender', $profile->gender) === $value)>
                                <span class="dot"></span>
                                {{ __($label) }}
                            </label>
                        @endforeach
                    </div>
                    @error('gender')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group {{ $errors->has('date_of_birth') ? 'has-error' : '' }}">
                    <label for="date_of_birth">{{ __('জন্ম তারিখ') }}</label>
                    <input id="date_of_birth" type="date" name="date_of_birth" value="{{ old('date_of_birth', $profile->date_of_birth?->format('Y-m-d')) }}" min="{{ now()->subYears(80)->format('Y-m-d') }}" max="{{ now()->subYears(18)->format('Y-m-d') }}" required>
                    @error('date_of_birth')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group {{ $errors->has('marital_status') ? 'has-error' : '' }}">
                    <label for="marital_status">{{ __('বৈবাহিক অবস্থা') }}</label>
                    <select id="marital_status" name="marital_status" required>
                        @foreach (config('matrimony.marital_statuses') as $value => $label)
                            <option value="{{ $value }}" @selected(old('marital_status', $profile->marital_status) === $value)>{{ __($label) }}</option>
                        @endforeach
                    </select>
                    @error('marital_status')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group {{ $errors->has('religion') ? 'has-error' : '' }}">
                    <label for="religion">{{ __('ধর্ম') }}</label>
                    <select id="religion" name="religion" required>
                        @foreach (config('matrimony.religions') as $religion)
                            <option value="{{ $religion }}" @selected(old('religion', $profile->religion) === $religion)>{{ __($religion) }}</option>
                        @endforeach
                    </select>
                    @error('religion')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group {{ $errors->has('height_cm') ? 'has-error' : '' }}">
                    <label for="height_cm">{{ __('উচ্চতা (সে.মি.)') }}</label>
                    <input id="height_cm" type="number" name="height_cm" value="{{ old('height_cm', $profile->height_cm) }}" min="130" max="210" required>
                    @error('height_cm')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group {{ $errors->has('district') ? 'has-error' : '' }}">
                    <label for="district">{{ __('বর্তমান জেলা') }}</label>
                    <select id="district" name="district" required>
                        @foreach (config('matrimony.divisions') as $division => $districts)
                            <optgroup label="{{ __($division) }} {{ __('বিভাগ') }}">
                                @foreach ($districts as $district)
                                    <option value="{{ $district }}" @selected(old('district', $profile->district) === $district)>{{ __($district) }}</option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                    @error('district')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group span-2 {{ $errors->has('about') ? 'has-error' : '' }}">
                    <label for="about">{{ __('নিজের সম্পর্কে') }} <span class="optional">{{ __('ঐচ্ছিক') }}</span></label>
                    <textarea id="about" name="about" placeholder="{{ __('আপনার ব্যক্তিত্ব, দৈনন্দিন জীবনযাপন, আগ্রহ ও জীবনের প্রত্যাশা সম্পর্কে লিখুন...') }}">{{ old('about', $profile->about) }}</textarea>
                    @error('about')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </section>

        <section class="form-section">
            <div class="form-section__head">
                <span class="form-section__num">{{ \App\Support\Bengali::num(2) }}</span>
                <div>
                    <h2>{{ __('শিক্ষা ও পেশা') }}</h2>
                    <p>{{ __('আপনার শিক্ষাগত যোগ্যতা ও কর্মজীবনের তথ্য।') }}</p>
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group {{ $errors->has('education_level') ? 'has-error' : '' }}">
                    <label for="education_level">{{ __('শিক্ষার স্তর') }}</label>
                    <select id="education_level" name="education_level" required>
                        @foreach (config('matrimony.education_levels') as $level)
                            <option value="{{ $level }}" @selected(old('education_level', $profile->education_level) === $level)>{{ __($level) }}</option>
                        @endforeach
                    </select>
                    @error('education_level')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group {{ $errors->has('education') ? 'has-error' : '' }}">
                    <label for="education">{{ __('শিক্ষা প্রতিষ্ঠান ও বিষয়') }}</label>
                    <input id="education" type="text" name="education" value="{{ old('education', $profile->education) }}" placeholder="{{ __('যেমন: বিবিএ, ঢাকা বিশ্ববিদ্যালয়') }}" required>
                    @error('education')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group {{ $errors->has('occupation') ? 'has-error' : '' }}">
                    <label for="occupation">{{ __('পেশা') }}</label>
                    <input id="occupation" type="text" name="occupation" value="{{ old('occupation', $profile->occupation) }}" placeholder="{{ __('যেমন: সফটওয়্যার ইঞ্জিনিয়ার') }}" required>
                    @error('occupation')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group {{ $errors->has('monthly_income') ? 'has-error' : '' }}">
                    <label for="monthly_income">{{ __('মাসিক আয় (টাকা)') }} <span class="optional">{{ __('ঐচ্ছিক') }}</span></label>
                    <input id="monthly_income" type="number" name="monthly_income" value="{{ old('monthly_income', $profile->monthly_income) }}" min="0" step="1000" placeholder="{{ __('যেমন: ৫০০০০') }}">
                    <p class="form-hint">{{ __('আয়ের তথ্য শুধুমাত্র লগইন করা সদস্যরা দেখতে পাবেন।') }}</p>
                    @error('monthly_income')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </section>

        <section class="form-section">
            <div class="form-section__head">
                <span class="form-section__num">{{ \App\Support\Bengali::num(3) }}</span>
                <div>
                    <h2>{{ __('পারিবারিক তথ্য') }}</h2>
                    <p>{{ __('পরিবার সম্পর্কে জানালে আপনার প্রোফাইল আরও বিশ্বাসযোগ্য হয়।') }}</p>
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group {{ $errors->has('father_occupation') ? 'has-error' : '' }}">
                    <label for="father_occupation">{{ __('পিতার পেশা') }} <span class="optional">{{ __('ঐচ্ছিক') }}</span></label>
                    <input id="father_occupation" type="text" name="father_occupation" value="{{ old('father_occupation', $profile->father_occupation) }}">
                    @error('father_occupation')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group {{ $errors->has('mother_occupation') ? 'has-error' : '' }}">
                    <label for="mother_occupation">{{ __('মাতার পেশা') }} <span class="optional">{{ __('ঐচ্ছিক') }}</span></label>
                    <input id="mother_occupation" type="text" name="mother_occupation" value="{{ old('mother_occupation', $profile->mother_occupation) }}">
                    @error('mother_occupation')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group {{ $errors->has('siblings') ? 'has-error' : '' }}">
                    <label for="siblings">{{ __('ভাই-বোনের সংখ্যা') }} <span class="optional">{{ __('ঐচ্ছিক') }}</span></label>
                    <input id="siblings" type="number" name="siblings" value="{{ old('siblings', $profile->siblings) }}" min="0" max="20">
                    @error('siblings')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group span-2 {{ $errors->has('family_details') ? 'has-error' : '' }}">
                    <label for="family_details">{{ __('পারিবারিক বিবরণ') }} <span class="optional">{{ __('ঐচ্ছিক') }}</span></label>
                    <textarea id="family_details" name="family_details" placeholder="{{ __('পরিবারের সদস্য, সামাজিক অবস্থান ও মূল্যবোধ সম্পর্কে লিখুন...') }}">{{ old('family_details', $profile->family_details) }}</textarea>
                    @error('family_details')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </section>

        <section class="form-section">
            <div class="form-section__head">
                <span class="form-section__num">{{ \App\Support\Bengali::num(4) }}</span>
                <div>
                    <h2>{{ __('সঙ্গী প্রত্যাশা') }}</h2>
                    <p>{{ __('কেমন জীবনসঙ্গী চান তা স্পষ্ট করলে মিল খুঁজে পাওয়া সহজ হয়।') }}</p>
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group {{ $errors->has('partner_age_min') ? 'has-error' : '' }}">
                    <label for="partner_age_min">{{ __('সঙ্গীর সর্বনিম্ন বয়স') }}</label>
                    <input id="partner_age_min" type="number" name="partner_age_min" value="{{ old('partner_age_min', $profile->partner_age_min) }}" min="18" max="65" placeholder="{{ __('যেমন: ২৪') }}">
                    @error('partner_age_min')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group {{ $errors->has('partner_age_max') ? 'has-error' : '' }}">
                    <label for="partner_age_max">{{ __('সঙ্গীর সর্বোচ্চ বয়স') }}</label>
                    <input id="partner_age_max" type="number" name="partner_age_max" value="{{ old('partner_age_max', $profile->partner_age_max) }}" min="18" max="65" placeholder="{{ __('যেমন: ৩২') }}">
                    @error('partner_age_max')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group span-2 {{ $errors->has('partner_education') ? 'has-error' : '' }}">
                    <label for="partner_education">{{ __('সঙ্গীর শিক্ষা') }} <span class="optional">{{ __('ঐচ্ছিক') }}</span></label>
                    <input id="partner_education" type="text" name="partner_education" value="{{ old('partner_education', $profile->partner_education) }}" placeholder="{{ __('যেমন: স্নাতক বা সমমান') }}">
                    @error('partner_education')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group span-2 {{ $errors->has('partner_expectations') ? 'has-error' : '' }}">
                    <label for="partner_expectations">{{ __('প্রত্যাশিত সঙ্গী সম্পর্কে') }} <span class="optional">{{ __('ঐচ্ছিক') }}</span></label>
                    <textarea id="partner_expectations" name="partner_expectations" placeholder="{{ __('সঙ্গীর ব্যক্তিত্ব, পারিবারিক মূল্যবোধ ও জীবনযাত্রা সম্পর্কে আপনার প্রত্যাশা লিখুন...') }}">{{ old('partner_expectations', $profile->partner_expectations) }}</textarea>
                    @error('partner_expectations')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn--primary">
                    <x-icon name="check" />
                    {{ __('পরিবর্তন সংরক্ষণ করুন') }}
                </button>
                <a href="{{ route('profiles.show', $profile) }}" class="btn btn--ghost">{{ __('প্রোফাইল দেখুন') }}</a>
            </div>
        </section>
    </form>
@endsection
