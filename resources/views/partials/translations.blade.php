@php
    $translations = [
        'locale' => app()->getLocale(),
        'site' => __('js.site'),
        'chat' => __('js.chat'),
        'call' => __('js.call'),
    ];
@endphp
<script>
    window.I18N = {!! json_encode($translations, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!};
</script>
