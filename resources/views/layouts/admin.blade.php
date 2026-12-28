@extends('layouts.app')

@section('content')
    <section class="dashboard-section">
        <div class="container">
            <div class="dashboard-layout">
                <aside class="dash-sidebar">
                    <div class="dash-user">
                        <x-avatar :name="auth()->user()->name" :tone="auth()->id() % 6" size="lg" />
                        <div class="dash-user__info">
                            <strong>{{ auth()->user()->name }}</strong>
                            <span>{{ __('সাইট মালিক') }}</span>
                            <span class="admin-tag"><x-icon name="shield" /> {{ __('অ্যাডমিন') }}</span>
                        </div>
                    </div>

                    <ul class="dash-nav">
                        <li>
                            <a class="{{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}" href="{{ route('admin.dashboard') }}">
                                <x-icon name="grid" />
                                {{ __('সারসংক্ষেপ') }}
                            </a>
                        </li>
                        <li>
                            <a class="{{ request()->routeIs('admin.payments.*') ? 'is-active' : '' }}" href="{{ route('admin.payments.index') }}">
                                <x-icon name="credit-card" />
                                {{ __('পেমেন্ট যাচাই') }}
                            </a>
                        </li>
                        <li>
                            <a class="{{ request()->routeIs('admin.members.*') ? 'is-active' : '' }}" href="{{ route('admin.members.index') }}">
                                <x-icon name="users" />
                                {{ __('সদস্য তালিকা') }}
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('home') }}">
                                <x-icon name="arrow-left" />
                                {{ __('ওয়েবসাইটে ফিরুন') }}
                            </a>
                        </li>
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
                    @yield('admin')
                </div>
            </div>
        </div>
    </section>
@endsection
