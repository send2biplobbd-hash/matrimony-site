@extends('layouts.dashboard')

@section('title', __('সদস্যপদ ও পেমেন্ট').' — '.__('জীবনসঙ্গী'))

@section('dashboard')
    <div class="dash-header">
        <div>
            <h1>{{ __('সদস্যপদ ও পেমেন্ট') }}</h1>
            <p>{{ __('মাসিক ২০০৳ অথবা ৩ মাসে ৫০০৳ — পেমেন্ট যাচাইয়ের পর সদস্যপদ স্বয়ংক্রিয়ভাবে সক্রিয় হয়।') }}</p>
        </div>
        @if ($user->hasActiveMembership())
            <span class="badge badge--gold">
                <x-icon name="award" />
                {{ __('সক্রিয় সদস্য') }}
            </span>
        @else
            <span class="badge badge--soft">{{ __('সাধারণ সদস্য') }}</span>
        @endif
    </div>

    <div class="membership-status">
        <div>
            <span class="eyebrow">{{ __('বর্তমান সদস্যপদ') }}</span>
            <h2>{{ __($user->membershipPlanName() ?? 'সাধারণ সদস্য') }}</h2>
            @if ($user->hasActiveMembership())
                <p>{{ __('আপনার সদস্যপদ সক্রিয় আছে। মেয়াদ শেষের আগে নবায়ন করলে নতুন সময় বর্তমান মেয়াদের সাথে যোগ হবে।') }}</p>
            @else
                <p>{{ __('এখনো পেইড সদস্যপদ সক্রিয় নেই। নিচের যেকোনো প্ল্যান নিয়ে প্রিমিয়াম সুবিধা শুরু করুন।') }}</p>
            @endif
        </div>

        @if ($user->hasActiveMembership())
            <div class="membership-status__stats">
                <div>
                    <span>{{ __('মেয়াদ শেষ') }}</span>
                    <strong>{{ \App\Support\Bengali::date($user->membership_expires_at) }}</strong>
                </div>
                <div>
                    <span>{{ __('বাকি আছে') }}</span>
                    <strong>{{ __(':count দিন', ['count' => \App\Support\Bengali::num($user->membershipDaysLeft())]) }}</strong>
                </div>
            </div>
        @endif
    </div>

    @if ($pendingPayment)
        <div class="membership-note">
            <x-icon name="clock" />
            <div>
                <strong>{{ __('আপনার একটি পেমেন্ট যাচাইয়ের অপেক্ষায় আছে।') }}</strong>
                <p style="margin: 0.2rem 0 0;">
                    {{ __($pendingPayment->planName()) }} · {{ \App\Support\Bengali::taka($pendingPayment->amount) }} · {{ __('ট্রানজেকশন:') }} {{ $pendingPayment->transaction_id }}
                    {{ __('অনুমোদনের পর সদস্যপদ স্বয়ংক্রিয়ভাবে সক্রিয় হবে।') }}
                </p>
            </div>
        </div>
    @else
        <form method="POST" action="{{ route('dashboard.membership.store') }}" class="membership-form">
            @csrf

            <section class="form-section">
                <div class="form-section__head">
                    <span class="form-section__num">{{ \App\Support\Bengali::num(1) }}</span>
                    <div>
                        <h2>{{ __('প্ল্যান নির্বাচন করুন') }}</h2>
                        <p>{{ __('আপনার প্রয়োজন অনুযায়ী মাসিক বা ত্রৈমাসিক সদস্যপদ বেছে নিন।') }}</p>
                    </div>
                </div>

                <div class="membership-plans">
                    @foreach ($plans as $code => $plan)
                        <label class="plan-option">
                            <input type="radio" name="plan" value="{{ $code }}" @checked(old('plan', $user->hasActiveMembership() ? $user->membership_plan : 'quarterly') === $code) required>
                            <span class="plan-option__body">
                                <strong>{{ __($plan['name']) }}</strong>
                                <span class="plan-option__price">{{ \App\Support\Bengali::taka($plan['amount']) }} <small>{{ __($plan['price_note']) }}</small></span>
                                <span class="plan-option__meta">{{ __($plan['description']) }}</span>
                                @if ($code === 'quarterly')
                                    <span class="plan-option__saving badge badge--gold">{{ __(':amount সাশ্রয়', ['amount' => \App\Support\Bengali::taka(100)]) }}</span>
                                @endif
                            </span>
                        </label>
                    @endforeach
                </div>

                @error('plan')
                    <p class="field-error" style="margin-top: 0.5rem;">{{ $message }}</p>
                @enderror
            </section>

            <section class="form-section">
                <div class="form-section__head">
                    <span class="form-section__num">{{ \App\Support\Bengali::num(2) }}</span>
                    <div>
                        <h2>{{ __('পেমেন্টের তথ্য') }}</h2>
                        <p>{{ __('টাকা পাঠানোর পর নিচের তথ্যগুলো সঠিকভাবে পূরণ করুন।') }}</p>
                    </div>
                </div>

                <div class="membership-pay-grid">
                    <div class="form-grid">
                        <div class="form-group {{ $errors->has('method') ? 'has-error' : '' }}">
                            <label for="method">{{ __('পেমেন্ট মাধ্যম') }}</label>
                            <select id="method" name="method" required>
                                @foreach (config('matrimony.membership_payment.methods') as $value => $label)
                                    <option value="{{ $value }}" @selected(old('method', 'bkash') === $value)>{{ __($label) }}</option>
                                @endforeach
                            </select>
                            @error('method')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group {{ $errors->has('sender_number') ? 'has-error' : '' }}">
                            <label for="sender_number">{{ __('যে নম্বর থেকে পাঠিয়েছেন') }}</label>
                            <input id="sender_number" type="tel" name="sender_number" value="{{ old('sender_number', $user->profile?->phone) }}" placeholder="01XXXXXXXXX" inputmode="numeric" required>
                            <p class="form-hint">{{ __('ব্যাংক ট্রান্সফারে অ্যাকাউন্ট নম্বর লিখুন।') }}</p>
                            @error('sender_number')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group span-2 {{ $errors->has('transaction_id') ? 'has-error' : '' }}">
                            <label for="transaction_id">{{ __('ট্রানজেকশন আইডি') }}</label>
                            <input id="transaction_id" type="text" name="transaction_id" value="{{ old('transaction_id') }}" placeholder="{{ __('যেমন: TXN12345678') }}" autocomplete="off" required>
                            <p class="form-hint">{{ __('পেমেন্ট অ্যাপ বা ব্যাংক থেকে পাওয়া ট্রানজেকশন আইডি দিন।') }}</p>
                            @error('transaction_id')
                                <p class="field-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <aside class="membership-instructions">
                        <h3>{{ __('টাকা পাঠানোর নিয়ম') }}</h3>
                        <ol>
                            <li>{{ __('উপরের প্ল্যান নির্বাচন করুন।') }}</li>
                            <li>{{ __('বিকাশ / নগদ / রকেটে নিচের নম্বরে টাকা পাঠান।') }}</li>
                            <li>{{ __('প্রেরকের নম্বর ও ট্রানজেকশন আইডি এখানে জমা দিন।') }}</li>
                            <li>{{ __('যাচাইয়ের পর সদস্যপদ স্বয়ংক্রিয়ভাবে চালু হবে।') }}</li>
                        </ol>
                        <p style="margin: 0 0 0.2rem;">{{ __('পেমেন্ট নম্বর:') }}</p>
                        <p class="payment-number">{{ \App\Support\Bengali::num(config('matrimony.membership_payment.number')) }}</p>
                    </aside>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn--primary">
                        <x-icon name="credit-card" />
                        {{ __('পেমেন্ট জমা দিন') }}
                    </button>
                    <span class="profile-actions__note">
                        <x-icon name="info" />
                        {{ __('একবারে একটি পেমেন্ট জমা দেওয়া যাবে') }}
                    </span>
                </div>
            </section>
        </form>
    @endif

    <section class="form-section">
        <div class="form-section__head">
            <span class="form-section__num">{{ \App\Support\Bengali::num(3) }}</span>
            <div>
                <h2>{{ __('পেমেন্টের ইতিহাস') }}</h2>
                <p>{{ __('আপনার জমা দেওয়া সব পেমেন্ট ও তাদের বর্তমান অবস্থা।') }}</p>
            </div>
        </div>

        @if ($payments->isEmpty())
            <div class="mini-empty">{{ __('এখনো কোনো পেমেন্ট জমা দেওয়া হয়নি।') }}</div>
        @else
            <div class="payment-history">
                @foreach ($payments as $payment)
                    <article class="payment-history__row">
                        <div class="payment-history__main">
                            <strong>{{ __($payment->planName()) }}</strong>
                            <span>{{ \App\Support\Bengali::taka($payment->amount) }} · {{ __($payment->methodLabel()) }} · {{ __('প্রেরক') }} {{ $payment->sender_number }}</span>
                            <span class="payment-history__meta">
                                {{ \App\Support\Bengali::date($payment->created_at) }} · {{ __('ট্রানজেকশন') }} {{ $payment->transaction_id }}
                            </span>
                        </div>
                        <div class="payment-history__side">
                            <span class="badge {{ $payment->statusBadge() }}">{{ __($payment->statusLabel()) }}</span>
                            @if ($payment->status === \App\Models\MembershipPayment::STATUS_REJECTED && $payment->admin_note)
                                <p>{{ __('কারণ:') }} {{ $payment->admin_note }}</p>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection
