@extends('layouts.app')

@section('title', __('আমাদের সম্পর্কে').' — '.__('জীবনসঙ্গী'))
@section('meta_description', __('জীবনসঙ্গী — বাংলাদেশের বিশ্বস্ত পাত্র-পাত্রী মিলনের প্ল্যাটফর্ম। আমাদের লক্ষ্য, মূল্যবোধ ও যাচাই প্রক্রিয়া সম্পর্কে জানুন।'))

@section('content')
    <section class="page-hero">
        <div class="container">
            <nav class="breadcrumb" aria-label="{{ __('ব্রেডক্রাম্ব') }}">
                <a href="{{ route('home') }}">{{ __('হোম') }}</a>
                <x-icon name="chevron-right" />
                <span>{{ __('আমাদের সম্পর্কে') }}</span>
            </nav>
            <span class="eyebrow">{{ __('আমাদের পরিচয়') }}</span>
            <h1>{{ __('বিশ্বাস ও সম্মানের বন্ধনে গড়া প্ল্যাটফর্ম') }}</h1>
            <p>{{ __('জীবনসঙ্গী তৈরি হয়েছে পরিবারভিত্তিক বিবাহ ব্যবস্থাকে আরও স্বচ্ছ, নিরাপদ ও সহজ করার লক্ষ্যে।') }}</p>
        </div>
    </section>

    <section class="section section--white">
        <div class="container">
            <div class="about-story">
                <div>
                    <span class="eyebrow">{{ __('আমাদের গল্প') }}</span>
                    <h2>{{ __('সঠিক মানুষ খুঁজে পাওয়ার যাত্রা সহজ করতেই আমাদের পথচলা') }}</h2>
                    <p>
                        {{ __('২০১৮ সালে ঢাকা থেকে শুরু হওয়া ছোট একটি উদ্যোগ আজ সারা দেশের হাজারো পরিবারের আস্থার ঠিকানা। আমরা বিশ্বাস করি — বিয়ে কেবল দুই ব্যক্তির নয়, দুই পরিবারের সচেতন সিদ্ধান্ত। তাই প্রতিটি প্রোফাইলে সত্যতা, গোপনীয়তা ও পারিবারিক মূল্যবোধকে সর্বোচ্চ গুরুত্ব দিই।') }}
                    </p>
                    <p>
                        {{ __('আমাদের সহায়তা টিম নিয়মিত প্রোফাইল যাচাই করে, সন্দেহজনক কার্যক্রম মনিটর করে এবং প্রয়োজনে পরিবারদের সাথে সরাসরি যোগাযোগ করে। ফলে পাত্র-পাত্রী উভয় পক্ষই নিশ্চিন্তে সিদ্ধান্ত নিতে পারেন।') }}
                    </p>
                    <div class="form-actions">
                        <a href="{{ route('register') }}" class="btn btn--primary">{{ __('বিনামূল্যে শুরু করুন') }}</a>
                        <a href="{{ route('profiles.index') }}" class="btn btn--outline">{{ __('পাত্র-পাত্রী দেখুন') }}</a>
                    </div>
                </div>

                <div class="about-visual">
                    <p class="about-visual__quote">
                        {{ __('“সঠিক সঙ্গী খোঁজার পথে স্বচ্ছতা আর পারিবারিক সম্মতিই সবচেয়ে বড় ভিত্তি — আমরা সেই ভিত্তিকেই শক্ত করি।”') }}
                    </p>
                    <div class="about-visual__badges">
                        <span class="badge badge--verified"><x-icon name="shield" /> {{ __('যাচাইকৃত প্রোফাইল') }}</span>
                        <span class="badge badge--gold"><x-icon name="lock" /> {{ __('গোপনীয়তা সুরক্ষিত') }}</span>
                        <span class="badge badge--soft"><x-icon name="users" /> {{ __('পারিবারিক সম্মতি') }}</span>
                    </div>
                    <div class="stats-strip__inner" style="border: 0; padding: 0; display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                        <div class="stat">
                            <strong>{{ \App\Support\Bengali::num(number_format(\App\Models\Profile::count())) }}+</strong>
                            <span>{{ __('সক্রিয় প্রোফাইল') }}</span>
                        </div>
                        <div class="stat">
                            <strong>{{ \App\Support\Bengali::num(64) }}</strong>
                            <span>{{ __('জেলার সদস্য') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section section--sand">
        <div class="container">
            <div class="section-head section-head--center">
                <span class="eyebrow">{{ __('আমাদের মূল্যবোধ') }}</span>
                <h2>{{ __('যে তিনটি নীতিতে আমরা অবিচল') }}</h2>
                <p>{{ __('প্রতিটি সিদ্ধান্তের মূলে থাকে সত্যতা, নিরাপত্তা ও পারিবারিক দৃষ্টিভঙ্গি।') }}</p>
            </div>

            <div class="value-grid">
                <article class="value-card">
                    <div class="value-card__icon"><x-icon name="shield" /></div>
                    <h3>{{ __('যাচাই ও সত্যতা') }}</h3>
                    <p>{{ __('মোবাইল, পরিচয়পত্র ও প্রয়োজনীয় প্রমাণ যাচাইয়ের পর প্রোফাইল প্রকাশ করা হয়। ভুল তথ্য পেলে অ্যাকাউন্ট বন্ধ করা হয়।') }}</p>
                </article>
                <article class="value-card">
                    <div class="value-card__icon"><x-icon name="lock" /></div>
                    <h3>{{ __('গোপনীয়তা প্রথমে') }}</h3>
                    <p>{{ __('ছবি ও যোগাযোগের নম্বর স্বয়ংক্রিয়ভাবে সুরক্ষিত থাকে। আপনার সম্মতি ছাড়া কোনো তথ্য তৃতীয় পক্ষের সাথে শেয়ার হয় না।') }}</p>
                </article>
                <article class="value-card">
                    <div class="value-card__icon"><x-icon name="users" /></div>
                    <h3>{{ __('পরিবারকে সাথে নিয়ে') }}</h3>
                    <p>{{ __('আগ্রহ, যোগাযোগ ও সিদ্ধান্তের প্রতিটি ধাপে পরিবারের সম্পৃক্ততাকে আমরা উৎসাহিত করি — সম্মান ও বিশ্বাসের জন্য।') }}</p>
                </article>
            </div>
        </div>
    </section>

    <section class="section section--white">
        <div class="container">
            <div class="section-head section-head--center">
                <span class="eyebrow">{{ __('সফল গল্প') }}</span>
                <h2>{{ __('আমাদের সদস্যদের নতুন শুরু') }}</h2>
            </div>

            <div class="story-grid">
                @foreach (config('matrimony.success_stories') as $index => $story)
                    <article class="story">
                        <div class="story__couple">
                            <x-avatar :name="__($story['name'])" :tone="$index * 2 % 6" />
                            <x-avatar :name="__($story['location'])" :tone="($index * 2 + 1) % 6" />
                            <strong>{{ __($story['name']) }}</strong>
                        </div>
                        <p class="story__quote">{{ __($story['quote']) }}</p>
                        <div class="story__meta">
                            <span>{{ __($story['location']) }}</span>
                            <span>{{ \App\Support\Bengali::num($story['year']) }}</span>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section section--tight">
        <div class="container">
            <div class="cta-band">
                <div>
                    <h2>{{ __('আপনার গল্পটাও শুরু হোক এখানেই') }}</h2>
                    <p>{{ __('বিনামূল্যে প্রোফাইল তৈরি করুন। আমাদের টিম আপনার যাত্রার প্রতিটি ধাপে পাশে থাকবে।') }}</p>
                </div>
                <div class="cta-band__actions">
                    <a href="{{ route('register') }}" class="btn btn--gold">{{ __('নিবন্ধন করুন') }}</a>
                    <a href="{{ route('contact') }}" class="btn btn--light">{{ __('যোগাযোগ করুন') }}</a>
                </div>
            </div>
        </div>
    </section>
@endsection
