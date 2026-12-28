<div class="topbar">
    <div class="container">
        <div class="topbar__left">
            <span>
                <x-icon name="phone" />
                {{ __('হেল্পলাইন:') }} <a href="tel:+8809612123456">{{ \App\Support\Bengali::num('09612-123456') }}</a>
            </span>
            <span>
                <x-icon name="clock" />
                {{ __('শনি–বৃহস্পতি, সকাল ৯টা – রাত ৯টা') }}
            </span>
        </div>
        <div class="topbar__links">
            <a href="{{ route('membership') }}">{{ __('সদস্যপদ') }}</a>
            <a href="{{ route('contact') }}">{{ __('সহায়তা') }}</a>
            @auth
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}">{{ __('অ্যাডমিন') }}</a>
                @endif
                <a href="{{ route('messages.index') }}">{{ __('বার্তা') }}</a>
                <a href="{{ route('dashboard') }}">{{ __('আমার অ্যাকাউন্ট') }}</a>
            @else
                <a href="{{ route('login') }}">{{ __('লগইন') }}</a>
            @endauth
            <x-language-switch />
        </div>
    </div>
</div>

<header class="site-header">
    <div class="container">
        <nav class="main-nav" aria-label="{{ __('প্রধান নেভিগেশন') }}">
            <x-brand />

            <ul class="nav-links">
                <li><a class="nav-link {{ request()->routeIs('home') ? 'is-active' : '' }}" href="{{ route('home') }}">{{ __('হোম') }}</a></li>
                <li><a class="nav-link {{ request()->routeIs('profiles.*') ? 'is-active' : '' }}" href="{{ route('profiles.index') }}">{{ __('পাত্র-পাত্রী') }}</a></li>
                <li><a class="nav-link" href="{{ route('home') }}#success-stories">{{ __('সাফল্য') }}</a></li>
                <li><a class="nav-link {{ request()->routeIs('membership') ? 'is-active' : '' }}" href="{{ route('membership') }}">{{ __('সদস্যপদ') }}</a></li>
                <li><a class="nav-link {{ request()->routeIs('about') ? 'is-active' : '' }}" href="{{ route('about') }}">{{ __('আমাদের সম্পর্কে') }}</a></li>
                <li><a class="nav-link {{ request()->routeIs('contact') ? 'is-active' : '' }}" href="{{ route('contact') }}">{{ __('যোগাযোগ') }}</a></li>
            </ul>

            <div class="nav-actions">
                @auth
                    <a class="account-chip" href="{{ route('dashboard') }}">
                        <x-avatar :name="auth()->user()->name" :tone="auth()->id() % 6" size="sm" />
                        <span>{{ auth()->user()->name }}</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="logout-form">
                        @csrf
                        <button type="submit" class="logout-btn" title="{{ __('লগআউট') }}" aria-label="{{ __('লগআউট') }}">
                            <x-icon name="log-out" />
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn--ghost btn--sm">{{ __('লগইন') }}</a>
                    <a href="{{ route('register') }}" class="btn btn--primary btn--sm">{{ __('বিনামূল্যে নিবন্ধন') }}</a>
                @endauth
            </div>

            <button type="button" class="nav-toggle" data-nav-toggle aria-expanded="false" aria-controls="mobile-menu" aria-label="{{ __('মেনু খুলুন') }}">
                <x-icon name="menu" />
            </button>
        </nav>
    </div>

    <div class="mobile-menu" id="mobile-menu">
        <div class="container">
            @auth
                <div class="mobile-menu__account">
                    <x-avatar :name="auth()->user()->name" :tone="auth()->id() % 6" />
                    <div>
                        <strong>{{ auth()->user()->name }}</strong>
                        <span>{{ auth()->user()->email }}</span>
                    </div>
                </div>
            @endauth

            <ul class="mobile-menu__links">
                <li><a href="{{ route('home') }}">{{ __('হোম') }} <x-icon name="chevron-right" /></a></li>
                <li><a href="{{ route('profiles.index') }}">{{ __('পাত্র-পাত্রী') }} <x-icon name="chevron-right" /></a></li>
                <li><a href="{{ route('home') }}#success-stories">{{ __('সাফল্য') }} <x-icon name="chevron-right" /></a></li>
                <li><a href="{{ route('membership') }}">{{ __('সদস্যপদ') }} <x-icon name="chevron-right" /></a></li>
                <li><a href="{{ route('about') }}">{{ __('আমাদের সম্পর্কে') }} <x-icon name="chevron-right" /></a></li>
                <li><a href="{{ route('contact') }}">{{ __('যোগাযোগ') }} <x-icon name="chevron-right" /></a></li>
            </ul>

            <x-language-switch variant="mobile" />

            <div class="mobile-menu__actions">
                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="btn btn--outline btn--sm">{{ __('অ্যাডমিন প্যানেল') }}</a>
                    @endif
                    <a href="{{ route('messages.index') }}" class="btn btn--outline btn--sm">{{ __('বার্তা') }}</a>
                    <a href="{{ route('dashboard') }}" class="btn btn--outline btn--sm">{{ __('ড্যাশবোর্ড') }}</a>
                    <a href="{{ route('dashboard.profile.edit') }}" class="btn btn--primary btn--sm">{{ __('প্রোফাইল সম্পাদনা') }}</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn--outline btn--sm">{{ __('লগইন') }}</a>
                    <a href="{{ route('register') }}" class="btn btn--primary btn--sm">{{ __('বিনামূল্যে নিবন্ধন') }}</a>
                @endauth
            </div>
        </div>
    </div>
</header>
