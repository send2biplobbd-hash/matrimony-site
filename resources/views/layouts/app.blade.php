<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#4a1024">

    <title>@yield('title', __('জীবনসঙ্গী').' — '.__('বিশ্বস্ত পাত্র-পাত্রী মিলন কেন্দ্র'))</title>
    <meta name="description" content="@yield('meta_description', __('জীবনসঙ্গী — বাংলাদেশের বিশ্বস্ত ম্যাট্রিমনি প্ল্যাটফর্ম। যাচাইকৃত পাত্র-পাত্রী প্রোফাইল, গোপনীয়তা সুরক্ষা ও পরিবারভিত্তিক মিলনের নির্ভরযোগ্য ঠিকানা।'))">

    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('title', __('জীবনসঙ্গী'))">
    <meta property="og:description" content="@yield('meta_description', __('যাচাইকৃত পাত্র-পাত্রী প্রোফাইলের সাথে বিশ্বস্ত মিলন।'))">

    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&family=Manrope:wght@500;600;700;800&family=Noto+Serif+Bengali:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">

    @stack('head')
</head>
<body class="@yield('body_class')">
    <a class="skip-link" href="#main">{{ __('মূল কনটেন্টে যান') }}</a>

    @include('partials.header')

    @if (session('status'))
        <div class="flash" role="status">
            <x-icon name="check-circle" />
            <span>{{ session('status') }}</span>
            <button type="button" class="flash__close" aria-label="{{ __('বন্ধ করুন') }}">&times;</button>
        </div>
    @endif

    @if (session('error'))
        <div class="flash flash--error" role="alert">
            <x-icon name="alert" />
            <span>{{ session('error') }}</span>
            <button type="button" class="flash__close" aria-label="{{ __('বন্ধ করুন') }}">&times;</button>
        </div>
    @endif

    <main id="main">
        @yield('content')
    </main>

    @include('partials.footer')

    <button type="button" class="back-to-top" aria-label="{{ __('উপরে ফিরুন') }}">
        <x-icon name="arrow-up" />
    </button>

    @auth
        <div class="incoming-call" data-incoming-calls data-url="{{ route('calls.incoming') }}" hidden aria-live="polite"></div>
    @endauth

    @include('partials.translations')

    <script src="{{ asset('js/site.js') }}" defer></script>
    <script src="{{ asset('js/chat.js') }}" defer></script>
    @stack('scripts')
</body>
</html>
