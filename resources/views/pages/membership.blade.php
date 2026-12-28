@extends('layouts.app')

@section('title', __('সদস্যপদ').' — '.__('জীবনসঙ্গী'))
@section('meta_description', __('জীবনসঙ্গীর সদস্যপদ প্ল্যান। বিনামূল্যে শুরু করুন, মাসিক ২০০৳ বা ৩ মাসে ৫০০৳ দিয়ে প্রিমিয়াম সুবিধা নিন।'))

@section('content')
    <section class="page-hero">
        <div class="container">
            <nav class="breadcrumb" aria-label="{{ __('ব্রেডক্রাম্ব') }}">
                <a href="{{ route('home') }}">{{ __('হোম') }}</a>
                <x-icon name="chevron-right" />
                <span>{{ __('সদস্যপদ') }}</span>
            </nav>
            <span class="eyebrow">{{ __('সদস্যপদ') }}</span>
            <h1>{{ __('আপনার প্রয়োজন অনুযায়ী সঠিক প্ল্যান') }}</h1>
            <p>{{ __('প্রোফাইল তৈরি ও ব্রাউজ সম্পূর্ণ বিনামূল্যে। যোগাযোগের তথ্য ও বিশেষ সুবিধার জন্য প্রয়োজন হলেই আপগ্রেড করুন।') }}</p>
        </div>
    </section>

    <section class="section section--white">
        <div class="container">
            <div class="plans">
                @foreach (config('matrimony.membership_plans') as $plan)
                    @php($isFree = $plan['amount'] === null)
                    <article class="plan {{ $plan['highlight'] ? 'plan--featured' : '' }}">
                        @if ($plan['highlight'])
                            <span class="plan__badge">{{ __('সবচেয়ে জনপ্রিয়') }}</span>
                        @endif
                        <h3>{{ __($plan['name']) }}</h3>
                        <div class="plan__price">{{ $isFree ? __($plan['price']) : \App\Support\Bengali::taka($plan['amount']) }} <small>{{ __($plan['price_note']) }}</small></div>
                        <p class="plan__desc">{{ __($plan['description']) }}</p>
                        <ul>
                            @foreach ($plan['features'] as $feature)
                                <li><x-icon name="check" /> {{ __($feature) }}</li>
                            @endforeach
                        </ul>
                        <a href="{{ auth()->check() ? ($isFree ? route('dashboard') : route('dashboard.membership')) : route('register') }}" class="btn {{ $plan['highlight'] ? 'btn--primary' : 'btn--outline' }} btn--block">
                            {{ $isFree ? __('বিনামূল্যে শুরু করুন') : __('প্ল্যান নিন') }}
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section section--sand" id="payments">
        <div class="container">
            <div class="prose-layout" style="padding: 0;">
                <div class="prose">
                    <h2>{{ __('পেমেন্ট পদ্ধতি') }}</h2>
                    <p>{!! __('সদস্যপদ সক্রিয় করতে আপনার ড্যাশবোর্ডের :link পেজ থেকে প্ল্যান নির্বাচন করে বিকাশ, নগদ, রকেট বা ব্যাংক ট্রান্সফারের মাধ্যমে টাকা পাঠান। এরপর প্রেরকের নম্বর ও ট্রানজেকশন আইডি জমা দিন।', ['link' => '<a href="'.(auth()->check() ? route('dashboard.membership') : route('login')).'">'.__('সদস্যপদ ও পেমেন্ট').'</a>']) !!}</p>
                    <div class="payment-methods">
                        <span class="payment-chip payment-chip--bkash"><span class="dot"></span> {{ __('বিকাশ') }}</span>
                        <span class="payment-chip payment-chip--nagad"><span class="dot"></span> {{ __('নগদ') }}</span>
                        <span class="payment-chip payment-chip--rocket"><span class="dot"></span> {{ __('রকেট') }}</span>
                        <span class="payment-chip"><span class="dot"></span> {{ __('ব্যাংক ট্রান্সফার') }}</span>
                    </div>
                    <h3>{{ __('সদস্যপদ নেওয়ার ধাপ') }}</h3>
                    <ul>
                        <li>{{ __('মাসিক ২০০৳ অথবা ৩ মাসে ৫০০৳ — পছন্দের প্ল্যানটি নির্বাচন করুন।') }}</li>
                        <li>{{ __('ড্যাশবোর্ডের সদস্যপদ পেজে দেখানো নম্বরে টাকা পাঠান।') }}</li>
                        <li>{{ __('প্রেরকের নম্বর ও ট্রানজেকশন আইডি জমা দিন।') }}</li>
                        <li>{{ __('মালিক/অ্যাডমিন যাচাই করার পর সদস্যপদ স্বয়ংক্রিয়ভাবে সক্রিয় হবে।') }}</li>
                    </ul>
                    <h3>{{ __('মেয়াদ ও রিফান্ড') }}</h3>
                    <p>{{ __('সদস্যপদ শেষ হওয়ার ৩ দিন আগে আমাদের টিম আপনাকে পুনর্নবীকরণের কথা মনে করিয়ে দেবে। সেবা গ্রহণ শুরু না হলে ৭ দিনের মধ্যে রিফান্ডের অনুরোধ করা যাবে।') }}</p>
                </div>

                <aside class="side-card">
                    <h3>{{ __('পেমেন্ট নম্বর') }}</h3>
                    <p style="margin-bottom: 0.9rem;">{{ __('বিকাশ / নগদ / রকেট (পার্সোনাল):') }}</p>
                    <p style="font-size: 1.05rem; font-weight: 700; color: var(--maroon-800);">
                        {{ \App\Support\Bengali::num(config('matrimony.membership_payment.number')) }}
                    </p>
                    <div class="form-actions" style="margin-top: 1rem;">
                        <a href="{{ auth()->check() ? route('dashboard.membership') : route('register') }}" class="btn btn--primary btn--sm">{{ __('পেমেন্ট করুন') }}</a>
                        <a href="{{ route('contact') }}" class="btn btn--outline btn--sm">{{ __('সহায়তা নিন') }}</a>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    <section class="section section--white">
        <div class="container">
            <div class="section-head section-head--center">
                <span class="eyebrow">{{ __('সাধারণ জিজ্ঞাসা') }}</span>
                <h2>{{ __('সদস্যপদ নিয়ে প্রশ্ন আছে?') }}</h2>
            </div>

            <div class="faq">
                <details>
                    <summary>{{ __('বিনামূল্যের সদস্য হিসেবেও কি প্রোফাইল দেখা যাবে?') }}</summary>
                    <p>{{ __('হ্যাঁ। বিনামূল্যে সদস্যরা সব প্রোফাইল ব্রাউজ করতে পারেন। মাসিক ২০০৳ বা ৩ মাসে ৫০০৳ দিয়ে প্রিমিয়াম সদস্যপদ নিলে যোগাযোগ ও অতিরিক্ত সুবিধা পাওয়া যায়।') }}</p>
                </details>
                <details>
                    <summary>{{ __('একই সাথে একাধিক প্ল্যান নেওয়া যাবে?') }}</summary>
                    <p>{{ __('না। একটি অ্যাকাউন্টে একই সময়ে একটি সক্রিয় প্ল্যান থাকবে। মেয়াদ শেষের আগে নবায়ন করলে নতুন সময় বর্তমান মেয়াদের সাথে যোগ হয়।') }}</p>
                </details>
                <details>
                    <summary>{{ __('পেমেন্টের রিসিট কি পাওয়া যাবে?') }}</summary>
                    <p>{{ __('অবশ্যই। সদস্যপদ সক্রিয় হওয়ার পর আপনার ইমেইলে ডিজিটাল রিসিট পাঠানো হয়। প্রয়োজনে ড্যাশবোর্ড থেকেও ডাউনলোড করা যায়।') }}</p>
                </details>
                <details>
                    <summary>{{ __('সদস্যপদ বাতিল করা যাবে?') }}</summary>
                    <p>{{ __('হ্যাঁ। যেকোনো সময় অটো-রিনিউ বন্ধ করা যাবে। ইতিমধ্যে পরিশোধিত মেয়াদের সুবিধা মেয়াদ শেষ পর্যন্ত বহাল থাকবে।') }}</p>
                </details>
            </div>
        </div>
    </section>

    <section class="section section--tight">
        <div class="container">
            <div class="cta-band">
                <div>
                    <h2>{{ __('প্রশ্ন থাকলে সরাসরি জিজ্ঞেস করুন') }}</h2>
                    <p>{{ __('আমাদের সহায়তা টিম সদস্যপদ, পেমেন্ট ও নিরাপত্তা বিষয়ে যেকোনো প্রশ্নের উত্তর দিতে প্রস্তুত।') }}</p>
                </div>
                <div class="cta-band__actions">
                    <a href="{{ route('contact') }}" class="btn btn--gold">{{ __('যোগাযোগ করুন') }}</a>
                    <a href="{{ route('register') }}" class="btn btn--light">{{ __('নিবন্ধন করুন') }}</a>
                </div>
            </div>
        </div>
    </section>
@endsection
