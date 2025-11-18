@if ($paginator->hasPages())
    <div class="tf-pagination mt-60">
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <span class="prev page-numbers disabled">
                <i class="icon--1"></i>
            </span>
        @else
            <a class="prev page-numbers" href="{{ $paginator->previousPageUrl() }}" wire:navigate>
                <i class="icon--1"></i>
            </a>
        @endif

        {{-- Pagination Elements --}}
        @foreach ($elements as $element)
            {{-- "Three Dots" Separator --}}
            @if (is_string($element))
                <span class="page-numbers">{{ $element }}</span>
            @endif

            {{-- Array Of Links --}}
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="page-numbers active">{{ $page }}</span>
                    @else
                        <a class="page-numbers" wire:navigate href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <a class="next page-numbers" href="{{ $paginator->nextPageUrl() }}" wire:navigate>
                <i class="icon-3"></i>
            </a>
        @else
            <span class="next page-numbers disabled">
                <i class="icon-3"></i>
            </span>
        @endif
    </div>
@endif
