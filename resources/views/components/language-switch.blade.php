@props(['variant' => 'default'])

<div {{ $attributes->class(['language-switch', 'language-switch--'.$variant]) }} role="group" aria-label="{{ __('ভাষা নির্বাচন') }}">
    <a href="{{ route('language.switch', 'bn') }}" hreflang="bn" lang="bn"
       @class(['is-active' => app()->getLocale() === 'bn'])
       aria-current="{{ app()->getLocale() === 'bn' ? 'true' : 'false' }}">বাংলা</a>
    <a href="{{ route('language.switch', 'en') }}" hreflang="en" lang="en"
       @class(['is-active' => app()->getLocale() === 'en'])
       aria-current="{{ app()->getLocale() === 'en' ? 'true' : 'false' }}">English</a>
</div>
