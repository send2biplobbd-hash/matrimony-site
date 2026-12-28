@extends('layouts.app')

@section('content')
    @php
        $sidebarProfile = auth()->user()->profile;
        $sidebarCompleteness = $sidebarProfile?->completeness() ?? 0;
        $unreadMessages = auth()->user()->unreadMessageCount();
    @endphp

    <section class="dashboard-section">
        <div class="container">
            <div class="dashboard-layout">
                <aside class="dash-sidebar">
                    <div class="dash-user">
                        <x-avatar :name="auth()->user()->name" :tone="auth()->id() % 6" size="lg" />
                        <div class="dash-user__info">
                            <strong>{{ auth()->user()->name }}</strong>
                            <span>{{ $sidebarProfile?->profile_code ?? __('প্রোফাইল নেই') }}</span>
                        </div>
                    </div>

                    <div class="completeness">
                        <div class="completeness__top">
                            <span>{{ __('প্রোফাইল সম্পূর্ণতা') }}</span>
                            <strong>{{ \App\Support\Bengali::num($sidebarCompleteness) }}%</strong>
                        </div>
                        <div class="progress">
                            <span style="width: {{ $sidebarCompleteness }}%"></span>
                        </div>
                    </div>

                    <ul class="dash-nav">
                        <li>
                            <a class="{{ request()->routeIs('dashboard') ? 'is-active' : '' }}" href="{{ route('dashboard') }}">
                                <x-icon name="grid" />
                                {{ __('ড্যাশবোর্ড') }}
                            </a>
                        </li>
                        <li>
                            <a class="{{ request()->routeIs('dashboard.profile.*') ? 'is-active' : '' }}" href="{{ route('dashboard.profile.edit') }}">
                                <x-icon name="user" />
                                {{ __('আমার প্রোফাইল') }}
                            </a>
                        </li>
                        <li>
                            <a class="{{ request()->routeIs('dashboard.interests') ? 'is-active' : '' }}" href="{{ route('dashboard.interests') }}">
                                <x-icon name="heart" />
                                {{ __('আগ্রহসমূহ') }}
                            </a>
                        </li>
                        <li>
                            <a class="{{ request()->routeIs('messages.*') ? 'is-active' : '' }}" href="{{ route('messages.index') }}">
                                <x-icon name="message" />
                                {{ __('বার্তা') }}
                                @if ($unreadMessages > 0)
                                    <span class="dash-nav__badge">{{ \App\Support\Bengali::num($unreadMessages) }}</span>
                                @endif
                            </a>
                        </li>
                        <li>
                            <a class="{{ request()->routeIs('dashboard.membership') ? 'is-active' : '' }}" href="{{ route('dashboard.membership') }}">
                                <x-icon name="credit-card" />
                                {{ __('সদস্যপদ ও পেমেন্ট') }}
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('profiles.index') }}">
                                <x-icon name="search" />
                                {{ __('প্রোফাইল ব্রাউজ') }}
                            </a>
                        </li>
                        @if (auth()->user()->isAdmin())
                            <li>
                                <a href="{{ route('admin.dashboard') }}">
                                    <x-icon name="shield" />
                                    {{ __('অ্যাডমিন প্যানেল') }}
                                </a>
                            </li>
                        @endif
                        <li class="dash-nav__logout">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit">
                                    <x-icon name="log-out" />
                                    {{ __('লগআউট') }}
                                </button>
                            </form>
                        </li>
                    </ul>
                </aside>

                <div class="dash-main">
                    @yield('dashboard')
                </div>
            </div>
        </div>
    </section>
@endsection
