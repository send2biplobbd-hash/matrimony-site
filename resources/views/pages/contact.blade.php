@extends('layouts.app')

@section('title', __('যোগাযোগ').' — '.__('জীবনসঙ্গী'))
@section('meta_description', __('জীবনসঙ্গীর সহায়তা টিমের সাথে যোগাযোগ করুন। ফোন, ইমেইল বা বার্তার মাধ্যমে আপনার প্রশ্ন ও পরামর্শ পাঠান।'))

@section('content')
    <section class="page-hero">
        <div class="container">
            <nav class="breadcrumb" aria-label="{{ __('ব্রেডক্রাম্ব') }}">
                <a href="{{ route('home') }}">{{ __('হোম') }}</a>
                <x-icon name="chevron-right" />
                <span>{{ __('যোগাযোগ') }}</span>
            </nav>
            <span class="eyebrow">{{ __('সহায়তা কেন্দ্র') }}</span>
            <h1>{{ __('আমরা আপনার পাশে আছি') }}</h1>
            <p>{{ __('প্রশ্ন, পরামর্শ বা অভিযোগ — যেকোনো বিষয়ে আমাদের সাথে যোগাযোগ করুন। টিম ২৪ ঘণ্টার মধ্যে উত্তর দেয়।') }}</p>
        </div>
    </section>

    <section class="section" style="padding-top: 0;">
        <div class="container">
            <div class="contact-grid">
                <div class="contact-info">
                    <div class="contact-info-card">
                        <div class="contact-info-card__icon"><x-icon name="phone" /></div>
                        <div>
                            <h3>{{ __('হেল্পলাইন') }}</h3>
                            <p>{{ __('শনি – বৃহস্পতি, সকাল ৯টা – রাত ১০টা') }}</p>
                            <a href="tel:+8809612345678">{{ \App\Support\Bengali::num('09612-345678') }}</a>
                        </div>
                    </div>

                    <div class="contact-info-card">
                        <div class="contact-info-card__icon"><x-icon name="mail" /></div>
                        <div>
                            <h3>{{ __('ইমেইল') }}</h3>
                            <p>{{ __('যেকোনো সময় লিখুন, ২৪ ঘণ্টার মধ্যে উত্তর পাবেন।') }}</p>
                            <a href="mailto:support@jibonsongi.test">support@jibonsongi.test</a>
                        </div>
                    </div>

                    <div class="contact-info-card">
                        <div class="contact-info-card__icon"><x-icon name="map-pin" /></div>
                        <div>
                            <h3>{{ __('অফিস') }}</h3>
                            <p>{!! __('বাড়ি ১২, রোড ৫, ধানমন্ডি<br>ঢাকা ১২০৯, বাংলাদেশ') !!}</p>
                        </div>
                    </div>

                    <div class="side-card" style="position: static;">
                        <h3><x-icon name="shield" /> {{ __('জরুরি নিরাপত্তা') }}</h3>
                        <p>{{ __('কোনো প্রোফাইল সন্দেহজনক মনে হলে প্রোফাইল পাতার “রিপোর্ট” অপশন ব্যবহার করুন। জরুরি প্রয়োজনে সরাসরি হেল্পলাইনে কল করুন।') }}</p>
                    </div>
                </div>

                <section class="form-section">
                    <div class="form-section__head">
                        <span class="form-section__num"><x-icon name="send" /></span>
                        <div>
                            <h2>{{ __('বার্তা পাঠান') }}</h2>
                            <p>{{ __('নিচের ফর্মটি পূরণ করুন — আমাদের টিম দ্রুত যোগাযোগ করবে।') }}</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('contact.store') }}" class="form-grid">
                        @csrf

                        <div class="form-group {{ $errors->has('name') ? 'has-error' : '' }}">
                            <label for="contact-name">{{ __('আপনার নাম') }}</label>
                            <input id="contact-name" type="text" name="name" value="{{ old('name', auth()->user()?->name) }}" required>
                            @error('name')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group {{ $errors->has('email') ? 'has-error' : '' }}">
                            <label for="contact-email">{{ __('ইমেইল') }}</label>
                            <input id="contact-email" type="email" name="email" value="{{ old('email', auth()->user()?->email) }}" required>
                            @error('email')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group {{ $errors->has('phone') ? 'has-error' : '' }}">
                            <label for="contact-phone">{{ __('মোবাইল নম্বর') }} <span class="optional">{{ __('ঐচ্ছিক') }}</span></label>
                            <input id="contact-phone" type="tel" name="phone" value="{{ old('phone') }}" placeholder="01XXXXXXXXX" inputmode="numeric">
                            @error('phone')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group {{ $errors->has('subject') ? 'has-error' : '' }}">
                            <label for="contact-subject">{{ __('বিষয়') }}</label>
                            <input id="contact-subject" type="text" name="subject" value="{{ old('subject') }}" placeholder="{{ __('যেমন: সদস্যপদ সংক্রান্ত প্রশ্ন') }}" required>
                            @error('subject')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group span-2 {{ $errors->has('message') ? 'has-error' : '' }}">
                            <label for="contact-message">{{ __('আপনার বার্তা') }}</label>
                            <textarea id="contact-message" name="message" placeholder="{{ __('বিস্তারিত লিখুন...') }}" required>{{ old('message') }}</textarea>
                            @error('message')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="span-2">
                            <button type="submit" class="btn btn--primary btn--block">
                                <x-icon name="send" />
                                {{ __('বার্তা পাঠান') }}
                            </button>
                            <p class="form-hint" style="margin-top: 0.6rem;">{!! __('বার্তা পাঠালে আপনি আমাদের :link মেনে নিচ্ছেন।', ['link' => '<a href="'.route('privacy').'">'.__('গোপনীয়তা নীতি').'</a>']) !!}</p>
                        </div>
                    </form>
                </section>
            </div>
        </div>
    </section>
@endsection
