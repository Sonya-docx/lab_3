@if ($paginator->hasPages())
    <nav class="pagination" aria-label="Навігація сторінками">

        {{-- Попередня сторінка --}}
        @if ($paginator->onFirstPage())
            <span class="pagination__arrow pagination__arrow--disabled">
                ←
            </span>
        @else
            <a class="pagination__arrow"
               href="{{ $paginator->previousPageUrl() }}">
                ←
            </a>
        @endif

        {{-- Номер поточної сторінки --}}
        <span class="pagination__info">
            Сторінка {{ $paginator->currentPage() }}
            з {{ $paginator->lastPage() }}
        </span>

        {{-- Наступна сторінка --}}
        @if ($paginator->hasMorePages())
            <a class="pagination__arrow"
               href="{{ $paginator->nextPageUrl() }}">
                →
            </a>
        @else
            <span class="pagination__arrow pagination__arrow--disabled">
                →
            </span>
        @endif

    </nav>
@endif