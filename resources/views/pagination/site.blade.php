@if ($paginator->hasPages())
    <nav class="pagination" role="navigation" aria-label="{{ __('পৃষ্ঠা নেভিগেশন') }}">
        @if ($paginator->onFirstPage())
            <span class="pagination__link is-disabled" aria-disabled="true">← {{ __('পূর্ববর্তী') }}</span>
        @else
            <a class="pagination__link" href="{{ $paginator->previousPageUrl() }}" rel="prev">← {{ __('পূর্ববর্তী') }}</a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="pagination__dots">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="pagination__link is-active" aria-current="page">{{ \App\Support\Bengali::num($page) }}</span>
                    @else
                        <a class="pagination__link" href="{{ $url }}">{{ \App\Support\Bengali::num($page) }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a class="pagination__link" href="{{ $paginator->nextPageUrl() }}" rel="next">{{ __('পরবর্তী') }} →</a>
        @else
            <span class="pagination__link is-disabled" aria-disabled="true">{{ __('পরবর্তী') }} →</span>
        @endif
    </nav>
@endif
