@extends('layouts.admin')

@section('title', __('পেমেন্ট যাচাই').' — '.__('জীবনসঙ্গী'))

@section('admin')
    <div class="dash-header">
        <div>
            <h1>{{ __('পেমেন্ট যাচাই') }}</h1>
            <p>{{ __('সদস্যদের জমা দেওয়া পেমেন্ট যাচাই করে অনুমোদন বা বাতিল করুন। অনুমোদনের সাথে সাথে সদস্যপদ সক্রিয় হবে।') }}</p>
        </div>
    </div>

    <div class="tabs">
        <a href="{{ route('admin.payments.index') }}" class="{{ $status === null ? 'is-active' : '' }}">
            {{ __('সব') }} ({{ \App\Support\Bengali::num($counts['all']) }})
        </a>
        <a href="{{ route('admin.payments.index', ['status' => 'pending']) }}" class="{{ $status === 'pending' ? 'is-active' : '' }}">
            {{ __('অপেক্ষমাণ') }} ({{ \App\Support\Bengali::num($counts['pending']) }})
        </a>
        <a href="{{ route('admin.payments.index', ['status' => 'approved']) }}" class="{{ $status === 'approved' ? 'is-active' : '' }}">
            {{ __('অনুমোদিত') }} ({{ \App\Support\Bengali::num($counts['approved']) }})
        </a>
        <a href="{{ route('admin.payments.index', ['status' => 'rejected']) }}" class="{{ $status === 'rejected' ? 'is-active' : '' }}">
            {{ __('বাতিল') }} ({{ \App\Support\Bengali::num($counts['rejected']) }})
        </a>
    </div>

    <section class="dash-panel">
        @forelse ($payments as $payment)
            @include('admin.partials.payment-row', ['payment' => $payment])
        @empty
            <div class="mini-empty">{{ __('এই তালিকায় কোনো পেমেন্ট নেই।') }}</div>
        @endforelse
    </section>

    {{ $payments->links('pagination.site') }}
@endsection
