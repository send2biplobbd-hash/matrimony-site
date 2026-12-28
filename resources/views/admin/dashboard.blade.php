@extends('layouts.admin')

@section('title', __('অ্যাডমিন প্যানেল').' — '.__('জীবনসঙ্গী'))

@section('admin')
    <div class="dash-header">
        <div>
            <h1>{{ __('অ্যাডমিন প্যানেল') }}</h1>
            <p>{{ __('সদস্যপদ পেমেন্ট যাচাই, সদস্য সংখ্যা ও মোট রাজস্বের সারসংক্ষেপ।') }}</p>
        </div>
        <a href="{{ route('admin.payments.index') }}" class="btn btn--primary btn--sm">
            <x-icon name="credit-card" />
            {{ __('পেমেন্ট যাচাই') }}
        </a>
    </div>

    <div class="dash-stats">
        <div class="dash-stat">
            <span class="dash-stat__label"><x-icon name="users" /> {{ __('মোট সদস্য') }}</span>
            <span class="dash-stat__value">{{ \App\Support\Bengali::num($stats['members']) }}</span>
        </div>
        <div class="dash-stat">
            <span class="dash-stat__label"><x-icon name="award" /> {{ __('সক্রিয় সদস্যপদ') }}</span>
            <span class="dash-stat__value">{{ \App\Support\Bengali::num($stats['active']) }}</span>
        </div>
        <div class="dash-stat">
            <span class="dash-stat__label"><x-icon name="clock" /> {{ __('অপেক্ষমাণ পেমেন্ট') }}</span>
            <span class="dash-stat__value">{{ \App\Support\Bengali::num($stats['pending']) }}</span>
        </div>
        <div class="dash-stat">
            <span class="dash-stat__label"><x-icon name="credit-card" /> {{ __('মোট আয়') }}</span>
            <span class="dash-stat__value">{{ \App\Support\Bengali::taka($stats['revenue']) }}</span>
        </div>
    </div>

    <section class="dash-panel">
        <div class="dash-panel__head">
            <h2>{{ __('অপেক্ষমাণ পেমেন্ট') }}</h2>
            <a href="{{ route('admin.payments.index', ['status' => 'pending']) }}" class="link-arrow">{{ __('সব দেখুন') }} <x-icon name="arrow-right" /></a>
        </div>

        @forelse ($pendingPayments as $payment)
            @include('admin.partials.payment-row', ['payment' => $payment])
        @empty
            <div class="mini-empty">{{ __('এই মুহূর্তে কোনো অপেক্ষমাণ পেমেন্ট নেই।') }}</div>
        @endforelse
    </section>

    <section class="dash-panel">
        <div class="dash-panel__head">
            <h2>{{ __('সাম্প্রতিক সদস্য') }}</h2>
            <a href="{{ route('admin.members.index') }}" class="link-arrow">{{ __('সব সদস্য') }} <x-icon name="arrow-right" /></a>
        </div>

        @foreach ($recentMembers as $member)
            <div class="admin-member">
                <x-avatar :name="$member->name" :tone="$member->id % 6" size="sm" />
                <div class="admin-member__info">
                    <strong>{{ $member->name }}</strong>
                    <span>{{ $member->email }}</span>
                </div>
                <div class="admin-member__meta">
                    @if ($member->hasActiveMembership())
                        <span class="badge badge--gold">{{ __($member->membershipPlanName()) }}</span>
                    @else
                        <span class="badge badge--soft">{{ __('সাধারণ সদস্য') }}</span>
                    @endif
                    <span>{{ \App\Support\Bengali::date($member->created_at) }}</span>
                </div>
            </div>
        @endforeach
    </section>
@endsection
