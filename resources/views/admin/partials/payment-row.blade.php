@props(['payment'])

<article class="admin-payment">
    <div class="admin-payment__user">
        <x-avatar :name="$payment->user->name" :tone="$payment->user_id % 6" size="sm" />
        <div>
            <strong>{{ $payment->user->name }}</strong>
            <span>{{ $payment->user->email }}</span>
        </div>
    </div>

    <div class="admin-payment__details">
        <strong>{{ __($payment->planName()) }} — {{ \App\Support\Bengali::taka($payment->amount) }}</strong>
        <span>{{ __($payment->methodLabel()) }} · {{ __('প্রেরক') }} {{ $payment->sender_number }}</span>
        <span>{{ __('ট্রানজেকশন:') }} {{ $payment->transaction_id }}</span>
    </div>

    <div class="admin-payment__status">
        <span class="badge {{ $payment->statusBadge() }}">{{ __($payment->statusLabel()) }}</span>
        <span>{{ \App\Support\Bengali::date($payment->created_at) }}</span>
    </div>

    @if ($payment->status === \App\Models\MembershipPayment::STATUS_PENDING)
        <div class="admin-payment__actions">
            <form method="POST" action="{{ route('admin.payments.approve', $payment) }}" onsubmit="return confirm('{{ __('এই পেমেন্টটি অনুমোদন করবেন?') }}')">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn--primary btn--sm">
                    <x-icon name="check" />
                    {{ __('অনুমোদন') }}
                </button>
            </form>

            <form method="POST" action="{{ route('admin.payments.reject', $payment) }}" class="reject-form" onsubmit="return confirm('{{ __('এই পেমেন্টটি বাতিল করবেন?') }}')">
                @csrf
                @method('PATCH')
                <input type="text" name="admin_note" placeholder="{{ __('বাতিলের কারণ (ঐচ্ছিক)') }}" maxlength="500">
                <button type="submit" class="btn btn--danger-soft btn--sm">{{ __('প্রত্যাখ্যান করুন') }}</button>
            </form>
        </div>
    @endif
</article>
