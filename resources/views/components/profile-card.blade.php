@props(['profile', 'interested' => false])

<article class="profile-card">
    <div class="profile-card__media tone-{{ $profile->tone }}">
        <a href="{{ route('profiles.show', $profile) }}" class="profile-card__media-link" aria-label="{{ __(':name-এর প্রোফাইল দেখুন', ['name' => $profile->name]) }}">
            <span class="profile-card__initial">{{ $profile->initial }}</span>
            <span class="profile-card__privacy">
                <x-icon name="lock" />
                {{ __('ছবি গোপন') }}
            </span>
        </a>
        <div class="profile-card__badges">
            @if ($profile->is_featured)
                <span class="badge badge--gold">{{ __('ফিচার্ড') }}</span>
            @endif
            @if ($profile->is_verified)
                <span class="badge badge--verified">
                    <x-icon name="check-circle" />
                    {{ __('যাচাইকৃত') }}
                </span>
            @endif
        </div>
    </div>

    <div class="profile-card__body">
        <div class="profile-card__title">
            <h3>
                <a href="{{ route('profiles.show', $profile) }}">{{ $profile->name }}</a>
            </h3>
            <span class="profile-card__code">{{ $profile->profile_code }}</span>
        </div>

        <p class="profile-card__meta">
            {{ \App\Support\Bengali::num($profile->age) }} {{ __('বছর') }} · {{ \App\Support\Bengali::height($profile->height_cm) }} · {{ __($profile->marital_label) }}
        </p>

        <p class="profile-card__line">
            <x-icon name="briefcase" />
            <span>{{ $profile->occupation }}</span>
        </p>

        <p class="profile-card__line">
            <x-icon name="graduation-cap" />
            <span>{{ __($profile->education_level) }}</span>
        </p>

        <div class="profile-card__footer">
            <span class="profile-card__location">
                <x-icon name="map-pin" />
                {{ __($profile->district) }}
            </span>

            @auth
                @if (auth()->id() !== $profile->user_id)
                    <form method="POST" action="{{ route('profiles.interest', $profile) }}" class="interest-form">
                        @csrf
                        <button type="submit" class="icon-btn {{ $interested ? 'is-active' : '' }}" title="{{ $interested ? __('আগ্রহ প্রত্যাহার করুন') : __('আগ্রহ পাঠান') }}" aria-label="{{ $interested ? __('আগ্রহ প্রত্যাহার করুন') : __('আগ্রহ পাঠান') }}" aria-pressed="{{ $interested ? 'true' : 'false' }}">
                            <x-icon name="heart" />
                        </button>
                    </form>
                @endif
            @else
                <a href="{{ route('login') }}" class="icon-btn" title="{{ __('আগ্রহ পাঠাতে লগইন করুন') }}" aria-label="{{ __('আগ্রহ পাঠাতে লগইন করুন') }}">
                    <x-icon name="heart" />
                </a>
            @endauth
        </div>
    </div>
</article>
