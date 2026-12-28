@extends('layouts.app')

@section('title', __('জীবনসঙ্গী').' — '.__('বিশ্বস্ত পাত্র-পাত্রী মিলন কেন্দ্র'))
@section('meta_description', __('বাংলাদেশের বিশ্বস্ত ম্যাট্রিমনি প্ল্যাটফর্ম। যাচাইকৃত পাত্র-পাত্রী প্রোফাইল, পরিবারভিত্তিক মিলন, গোপনীয়তা সুরক্ষা ও সহজ অনুসন্ধান — সবই এক জায়গায়।'))

@section('content')
    <section class="hero">
        <div class="container">
            <div class="hero__grid">
                <div>
                    <span class="eyebrow">{{ __('বাংলাদেশের বিশ্বস্ত ম্যাট্রিমনি প্ল্যাটফর্ম') }}</span>

                    <h1>{!! __('তোমার জীবনের <span class="highlight">সঙ্গী</span> খুঁজে নাও বিশ্বস্ততায়') !!}</h1>

                    <p class="hero__lead">
                        {{ __('পরিবারের সম্মান ও আপনার পছন্দের ভারসাম্য রেখে যাচাইকৃত পাত্র-পাত্রীর সাথে পরিচয় করুন। সম্পূর্ণ গোপনীয়তা, বিস্তারিত প্রোফাইল এবং সহজ অনুসন্ধান — সবকিছু এক জায়গায়।') }}
                    </p>

                    <form class="search-card" method="GET" action="{{ route('profiles.index') }}">
                        <div class="search-card__grid">
                            <div class="search-field">
                                <label for="hero-gender">{{ __('আমি খুঁজছি') }}</label>
                                <select id="hero-gender" name="gender">
                                    <option value="">{{ __('সব পাত্র-পাত্রী') }}</option>
                                    <option value="male">{{ __('পাত্র') }}</option>
                                    <option value="female">{{ __('পাত্রী') }}</option>
                                </select>
                            </div>

                            <div class="search-field">
                                <label for="hero-district">{{ __('জেলা') }}</label>
                                <select id="hero-district" name="district">
                                    <option value="">{{ __('সব জেলা') }}</option>
                                    @foreach (config('matrimony.districts') as $district)
                                        <option value="{{ $district }}">{{ __($district) }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="search-field">
                                <label for="hero-age">{{ __('বয়স') }}</label>
                                <select id="hero-age" name="age_range">
                                    <option value="">{{ __('যেকোনো বয়স') }}</option>
                                    @foreach (config('matrimony.age_ranges') as $range => $label)
                                        <option value="{{ $range }}">{{ __($label) }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <button type="submit" class="btn btn--primary">
                                <x-icon name="search" />
                                {{ __('খুঁজুন') }}
                            </button>
                        </div>

                        <p class="search-card__hint">
                            {{ __('জনপ্রিয়:') }}
                            <a href="{{ route('profiles.index', ['district' => 'ঢাকা']) }}">{{ __('ঢাকা') }}</a>
                            <a href="{{ route('profiles.index', ['district' => 'চট্টগ্রাম']) }}">{{ __('চট্টগ্রাম') }}</a>
                            <a href="{{ route('profiles.index', ['education_level' => 'স্নাতকোত্তর']) }}">{{ __('স্নাতকোত্তর') }}</a>
                            <a href="{{ route('profiles.index', ['q' => 'শিক্ষক']) }}">{{ __('শিক্ষক') }}</a>
                        </p>
                    </form>

                    <div class="hero__trust">
                        <div class="avatar-stack" aria-hidden="true">
                            @foreach ($featuredProfiles->take(4) as $profile)
                                <x-avatar :name="$profile->name" :tone="$profile->tone" size="sm" />
                            @endforeach
                        </div>
                        <p>
                            <span class="stars" aria-hidden="true">★★★★★</span><br>
                            <strong>{{ \App\Support\Bengali::num(number_format($stats['profiles'])) }}+</strong> {{ __('পরিবার আমাদের উপর আস্থা রেখেছে') }}
                        </p>
                    </div>
                </div>

                <div class="hero__visual">
                    <span class="hero__ring hero__ring--one" aria-hidden="true"></span>
                    <span class="hero__ring hero__ring--two" aria-hidden="true"></span>

                    <div class="hero__frame">
                        <img src="{{ asset('images/hero-couple.png') }}" alt="{{ __('ঐতিহ্যবাহী বিয়ের পোশাকে একটি সুখী দম্পতি') }}" fetchpriority="high">
                    </div>

                    <div class="hero__float hero__float--verified">
                        <span class="float-icon float-icon--green"><x-icon name="check-circle" /></span>
                        <span>{{ \App\Support\Bengali::num(100) }}% {{ __('যাচাইকৃত') }}<small>{{ __('প্রতিটি প্রোফাইল পর্যালোচিত') }}</small></span>
                    </div>

                    <div class="hero__float hero__float--match">
                        <span class="match-avatars">
                            <x-avatar :name="__('সাদিয়া')" tone="2" size="sm" />
                            <x-avatar :name="__('তানভীর')" tone="0" size="sm" />
                        </span>
                        <span>{{ __('নতুন ম্যাচ') }}<small>{{ __('আপনার পছন্দের অপেক্ষায়') }}</small></span>
                    </div>

                    <div class="hero__float hero__float--stories">
                        <span class="float-icon"><x-icon name="heart" /></span>
                        <span>{{ \App\Support\Bengali::num('2,500') }}+ {{ __('সফল বিয়ে') }}<small>{{ __('গত পাঁচ বছরে') }}</small></span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="stats-strip">
        <div class="container">
            <div class="stats-strip__inner">
                <div class="stat">
                    <span class="stat__value">{{ \App\Support\Bengali::num('10,000') }}+</span>
                    <span class="stat__label">{{ __('যাচাইকৃত প্রোফাইল') }}</span>
                </div>
                <div class="stat">
                    <span class="stat__value">{{ \App\Support\Bengali::num(64) }}</span>
                    <span class="stat__label">{{ __('জেলা জুড়ে সেবা') }}</span>
                </div>
                <div class="stat">
                    <span class="stat__value">{{ \App\Support\Bengali::num('2,500') }}+</span>
                    <span class="stat__label">{{ __('সফল বিয়ে') }}</span>
                </div>
                <div class="stat">
                    <span class="stat__value">{{ \App\Support\Bengali::num(98) }}%</span>
                    <span class="stat__label">{{ __('সদস্য সন্তুষ্টি') }}</span>
                </div>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="eyebrow">{{ __('নির্বাচিত প্রোফাইল') }}</span>
                    <h2>{{ __('আজকের ফিচার্ড পাত্র-পাত্রী') }}</h2>
                    <p>{{ __('পরিবারভিত্তিক তথ্য, শিক্ষা, পেশা ও প্রত্যাশা — সবকিছু বিস্তারিত জানুন, তারপর সিদ্ধান্ত নিন।') }}</p>
                </div>
                <a href="{{ route('profiles.index') }}" class="link-arrow">
                    {{ __('সব প্রোফাইল দেখুন') }}
                    <x-icon name="arrow-right" />
                </a>
            </div>

            <div class="profile-grid">
                @foreach ($featuredProfiles as $profile)
                    <x-profile-card :profile="$profile" :interested="in_array($profile->id, $interestedProfileIds, true)" />
                @endforeach
            </div>
        </div>
    </section>

    <section class="section section--white">
        <div class="container">
            <div class="section-head section-head--center">
                <span class="eyebrow">{{ __('সহজ তিন ধাপ') }}</span>
                <h2>{{ __('যেভাবে শুরু করবেন') }}</h2>
                <p>{{ __('মাত্র কয়েক মিনিটে প্রোফাইল তৈরি করুন এবং আপনার পছন্দের মানুষের সাথে পরিচয়ের পথ শুরু করুন।') }}</p>
            </div>

            <div class="steps">
                <article class="step">
                    <span class="step__icon"><x-icon name="user" /></span>
                    <h3>{{ __('প্রোফাইল তৈরি করুন') }}</h3>
                    <p>{{ __('বিনামূল্যে অ্যাকাউন্ট খুলুন। আপনার শিক্ষা, পেশা, পরিবার ও প্রত্যাশার বিস্তারিত তথ্য দিন।') }}</p>
                </article>

                <article class="step">
                    <span class="step__icon"><x-icon name="search" /></span>
                    <h3>{{ __('পছন্দের প্রোফাইল খুঁজুন') }}</h3>
                    <p>{{ __('জেলা, বয়স, শিক্ষা, ধর্ম ও বৈবাহিক অবস্থা অনুযায়ী যাচাইকৃত প্রোফাইল ব্রাউজ করুন।') }}</p>
                </article>

                <article class="step">
                    <span class="step__icon"><x-icon name="heart" /></span>
                    <h3>{{ __('আগ্রহ পাঠিয়ে যোগাযোগ শুরু করুন') }}</h3>
                    <p>{{ __('পছন্দ হলে আগ্রহ পাঠান। পরিবারের সম্মতি ও নিরাপদ যোগাযোগের মাধ্যমে এগিয়ে যান।') }}</p>
                </article>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="eyebrow">{{ __('আমাদের অঙ্গীকার') }}</span>
                    <h2>{{ __('কেন পরিবারগুলো জীবনসঙ্গী বেছে নেন') }}</h2>
                    <p>{{ __('বিশ্বাস ও স্বচ্ছতাই আমাদের মূল ভিত্তি — প্রতিটি প্রোফাইলে যত্নের ছোঁয়া।') }}</p>
                </div>
            </div>

            <div class="feature-grid">
                <article class="feature">
                    <span class="feature__icon"><x-icon name="shield" /></span>
                    <h3>{{ __('যাচাইকৃত প্রোফাইল') }}</h3>
                    <p>{{ __('মোবাইল ও পরিচয় যাচাইয়ের পর প্রোফাইল প্রকাশ করা হয়, যাতে আপনি নিশ্চিন্ত থাকতে পারেন।') }}</p>
                </article>

                <article class="feature">
                    <span class="feature__icon"><x-icon name="lock" /></span>
                    <h3>{{ __('সম্পূর্ণ গোপনীয়তা') }}</h3>
                    <p>{{ __('ছবি ও যোগাযোগের তথ্য নিয়ন্ত্রিত। আপনার অনুমতি ছাড়া কোনো তথ্য প্রকাশ পায় না।') }}</p>
                </article>

                <article class="feature">
                    <span class="feature__icon"><x-icon name="map-pin" /></span>
                    <h3>{{ __('জেলাভিত্তিক অনুসন্ধান') }}</h3>
                    <p>{{ __('৬৪ জেলার প্রোফাইল সহজে খুঁজুন এবং আপনার এলাকার পরিবারের সাথে সংযোগ তৈরি করুন।') }}</p>
                </article>

                <article class="feature">
                    <span class="feature__icon"><x-icon name="users" /></span>
                    <h3>{{ __('পরিবারমুখী ম্যাচিং') }}</h3>
                    <p>{{ __('শুধু ব্যক্তিগত পছন্দ নয়, পারিবারিক মূল্যবোধ ও দীর্ঘমেয়াদি সামঞ্জস্যকেও গুরুত্ব দেওয়া হয়।') }}</p>
                </article>
            </div>
        </div>
    </section>

    <section class="section section--sand" id="success-stories">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="eyebrow">{{ __('সফল গল্প') }}</span>
                    <h2>{{ __('যাদের নতুন শুরু আমাদের জীবন বদলে দিয়েছে') }}</h2>
                    <p>{{ __('আমাদের সদস্যদের বাস্তব অভিজ্ঞতা — বিশ্বাস, সম্মান আর পরিবারের সম্মতিতে গড়া সুখের সংসার।') }}</p>
                </div>
                <a href="{{ route('register') }}" class="link-arrow">
                    {{ __('আপনার গল্প শুরু করুন') }}
                    <x-icon name="arrow-right" />
                </a>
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
                            <span class="stars" aria-label="{{ __('৫ স্টার') }}">★★★★★</span>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section section--white">
        <div class="container">
            <div class="section-head section-head--center">
                <span class="eyebrow">{{ __('সদস্যপদ') }}</span>
                <h2>{{ __('আপনার প্রয়োজনে সঠিক প্ল্যান') }}</h2>
                <p>{{ __('বিনামূল্যে শুরু করুন। যোগাযোগ ও বিশেষ সুবিধার জন্য প্রয়োজন হলেই প্রিমিয়ামে আপগ্রেড করুন।') }}</p>
            </div>

            <div class="plans">
                @foreach (config('matrimony.membership_plans') as $plan)
                    <article class="plan {{ $plan['highlight'] ? 'plan--featured' : '' }}">
                        @if ($plan['highlight'])
                            <span class="plan__badge">{{ __('সবচেয়ে জনপ্রিয়') }}</span>
                        @endif
                        <h3>{{ __($plan['name']) }}</h3>
                        <div class="plan__price">{{ __($plan['price']) }} <small>{{ __($plan['price_note']) }}</small></div>
                        <p class="plan__desc">
                            @if ($plan['highlight'])
                                {{ __('পরিবারভিত্তিক মিলনের জন্য সবচেয়ে বেশি বেছে নেওয়া প্ল্যান।') }}
                            @else
                                {{ __(':name-এর জন্য নির্ধারিত সুবিধাসমূহ।', ['name' => __($plan['name'])]) }}
                            @endif
                        </p>
                        <ul>
                            @foreach ($plan['features'] as $feature)
                                <li><x-icon name="check" /> {{ __($feature) }}</li>
                            @endforeach
                        </ul>
                        <a href="{{ route('membership') }}" class="btn {{ $plan['highlight'] ? 'btn--primary' : 'btn--outline' }} btn--block">
                            {{ __('বিস্তারিত দেখুন') }}
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section" id="faq">
        <div class="container">
            <div class="section-head section-head--center">
                <span class="eyebrow">{{ __('সাধারণ জিজ্ঞাসা') }}</span>
                <h2>{{ __('আপনার প্রশ্নের উত্তর') }}</h2>
                <p>{{ __('আরও কিছু জানতে চাইলে আমাদের সহায়তা টিম সবসময় পাশে আছে।') }}</p>
            </div>

            <div class="faq">
                <details>
                    <summary>{{ __('জীবনসঙ্গীতে নিবন্ধন করতে কত খরচ হয়?') }}</summary>
                    <p>{{ __('প্রোফাইল তৈরি ও ব্রাউজ করা সম্পূর্ণ বিনামূল্যে। যোগাযোগের তথ্য দেখতে বা উন্নত সুবিধা পেতে প্রিমিয়াম সদস্যপদ নিতে পারেন।') }}</p>
                </details>
                <details>
                    <summary>{{ __('ছবি ও ব্যক্তিগত তথ্য কি সবার দেখতে পায়?') }}</summary>
                    <p>{{ __('না। প্রোফাইলের ছবি ও যোগাযোগের নম্বর স্বয়ংক্রিয়ভাবে সুরক্ষিত থাকে। লগইন করা সদস্য এবং আপনার অনুমতিপ্রাপ্ত ব্যক্তিরাই নির্দিষ্ট তথ্য দেখতে পারেন।') }}</p>
                </details>
                <details>
                    <summary>{{ __('প্রোফাইলগুলো কীভাবে যাচাই করা হয়?') }}</summary>
                    <p>{{ __('মোবাইল নম্বর, পরিচয়পত্র ও প্রয়োজনীয় তথ্য যাচাইয়ের পর প্রোফাইলে “যাচাইকৃত” ব্যাজ যুক্ত হয়। সন্দেহজনক প্রোফাইল দ্রুত অপসারণ করা হয়।') }}</p>
                </details>
                <details>
                    <summary>{{ __('আগ্রহ পাঠানোর পর কী হয়?') }}</summary>
                    <p>{{ __('প্রোফাইল মালিক আপনার আগ্রহ দেখতে পান এবং চাইলে উত্তর দেন। উভয় পক্ষের সম্মতিতে যোগাযোগের অনুমতি সক্রিয় হয়।') }}</p>
                </details>
                <details>
                    <summary>{{ __('প্রোফাইল মুছে ফেলতে পারব কি?') }}</summary>
                    <p>{{ __('হ্যাঁ। ড্যাশবোর্ড থেকে যেকোনো সময় প্রোফাইল লুকিয়ে রাখা বা অ্যাকাউন্ট মুছে ফেলার অনুরোধ করা যাবে। সহায়তা টিম ২৪ ঘণ্টার মধ্যে প্রক্রিয়া সম্পন্ন করে।') }}</p>
                </details>
            </div>
        </div>
    </section>

    <section class="section section--tight">
        <div class="container">
            <div class="cta-band">
                <div>
                    <h2>{{ __('আজই শুরু হোক আপনার নতুন অধ্যায়') }}</h2>
                    <p>{{ __('বিনামূল্যে প্রোফাইল তৈরি করুন এবং হাজারো যাচাইকৃত পাত্র-পাত্রীর মধ্যে খুঁজে নিন আপনার জীবনের সঙ্গীকে।') }}</p>
                </div>
                <div class="cta-band__actions">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn--gold">{{ __('আমার ড্যাশবোর্ড') }}</a>
                        <a href="{{ route('profiles.index') }}" class="btn btn--light">{{ __('পাত্র-পাত্রী দেখুন') }}</a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn--gold">{{ __('বিনামূল্যে নিবন্ধন') }}</a>
                        <a href="{{ route('profiles.index') }}" class="btn btn--light">{{ __('পাত্র-পাত্রী দেখুন') }}</a>
                    @endauth
                </div>
            </div>
        </div>
    </section>
@endsection
