@if ($paginator->hasPages())
    <nav class="lf-pagination" role="navigation" aria-label="{{ __('ui.pagination.nav_label') }}">
        <p class="lf-pagination__summary">
            {{ __('ui.pagination.showing', ['from' => $paginator->firstItem(), 'to' => $paginator->lastItem(), 'total' => $paginator->total()]) }}
        </p>

        <div class="lf-pagination__controls">
            @if ($paginator->onFirstPage())
                <span class="lf-page-btn lf-page-btn--disabled" aria-disabled="true" aria-label="{{ __('ui.pagination.previous') }}">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.5 6-6 6 6 6" />
                    </svg>
                </span>
            @else
                <a class="lf-page-btn" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="{{ __('ui.pagination.previous') }}">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.5 6-6 6 6 6" />
                    </svg>
                </a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="lf-page-ellipsis" aria-hidden="true">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="lf-page-btn lf-page-btn--active" aria-current="page">{{ $page }}</span>
                        @else
                            <a class="lf-page-btn" href="{{ $url }}">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a class="lf-page-btn" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="{{ __('ui.pagination.next') }}">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m9.5 6 6 6-6 6" />
                    </svg>
                </a>
            @else
                <span class="lf-page-btn lf-page-btn--disabled" aria-disabled="true" aria-label="{{ __('ui.pagination.next') }}">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m9.5 6 6 6-6 6" />
                    </svg>
                </span>
            @endif
        </div>
    </nav>
@endif
