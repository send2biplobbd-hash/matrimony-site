@extends('layouts.admin')

@section('title', __('সদস্য তালিকা').' — '.__('জীবনসঙ্গী'))

@section('admin')
    <div class="dash-header">
        <div>
            <h1>{{ __('সদস্য তালিকা') }}</h1>
            <p>{{ __('নিবন্ধিত সদস্য, তাদের সদস্যপদের অবস্থা ও পেমেন্টের সংখ্যা দেখুন।') }}</p>
        </div>
        <form method="GET" action="{{ route('admin.members.index') }}" class="admin-search">
            <input type="search" name="q" value="{{ $search }}" placeholder="{{ __('নাম বা ইমেল দিয়ে খুঁজুন') }}" aria-label="{{ __('সদস্য খুঁজুন') }}">
            <button type="submit" class="btn btn--outline btn--sm">{{ __('খুঁজুন') }}</button>
        </form>
    </div>

    <section class="dash-panel">
        @forelse ($members as $member)
            <div class="admin-member">
                <x-avatar :name="$member->name" :tone="$member->id % 6" size="sm" />
                <div class="admin-member__info">
                    <strong>{{ $member->name }}</strong>
                    <span>{{ $member->email }}</span>
                    <span>{{ $member->profile?->phone ?? __('ফোন দেওয়া হয়নি') }} · {{ __('যোগদান') }} {{ \App\Support\Bengali::date($member->created_at) }}</span>
                </div>
                <div class="admin-member__meta">
                    @if ($member->hasActiveMembership())
                        <span class="badge badge--gold">{{ __($member->membershipPlanName()) }} · {{ __(':count দিন বাকি', ['count' => \App\Support\Bengali::num($member->membershipDaysLeft())]) }}</span>
                    @else
                        <span class="badge badge--soft">{{ __('সাধারণ সদস্য') }}</span>
                    @endif
                    <span>{{ __('পেমেন্ট:') }} {{ \App\Support\Bengali::num($member->membership_payments_count) }}</span>
                </div>
            </div>
        @empty
            <div class="mini-empty">{{ __('কোনো সদস্য খুঁজে পাওয়া যায়নি।') }}</div>
        @endforelse
    </section>

    {{ $members->links('pagination.site') }}
@endsection
