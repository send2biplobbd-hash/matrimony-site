@extends('layouts.app')

@section('title', __('পাতাটি খুঁজে পাওয়া যায়নি').' — '.__('জীবনসঙ্গী'))

@section('content')
    <section class="error-section">
        <div class="container">
            <p class="error-code">{{ \App\Support\Bengali::num(404) }}</p>
            <h1>{{ __('দুঃখিত, পাতাটি খুঁজে পাওয়া যায়নি') }}</h1>
            <p>{{ __('আপনি যে পাতাটি খুঁজছেন সেটি সরানো হয়েছে, নাম বদলেছে অথবা কখনোই ছিল না। নিচের লিংক থেকে আবার শুরু করুন।') }}</p>
            <div class="error-actions">
                <a href="{{ route('home') }}" class="btn btn--primary">{{ __('হোমে ফিরে যান') }}</a>
                <a href="{{ route('profiles.index') }}" class="btn btn--outline">{{ __('পাত্র-পাত্রী দেখুন') }}</a>
                <a href="{{ route('contact') }}" class="btn btn--ghost">{{ __('সহায়তা নিন') }}</a>
            </div>
        </div>
    </section>
@endsection
