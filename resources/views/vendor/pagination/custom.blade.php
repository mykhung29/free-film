@if ($paginator->hasPages())
    <div class="pagination flex items-center justify-center space-x-2 my-6">

        {{-- Previous Page --}}
        @if ($paginator->onFirstPage())
            <button class="pagination-btn opacity-50 cursor-not-allowed">
                <i class="fas fa-chevron-left"></i>
            </button>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="pagination-btn">
                <i class="fas fa-chevron-left"></i>
            </a>
        @endif

        {{-- Page Numbers --}}
        @foreach ($elements as $element)
            {{-- Dấu ... --}}
            @if (is_string($element))
                <span class="text-gray-400 px-2">...</span>
            @endif

            {{-- Danh sách số trang --}}
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <a href="#" class="pagination-btn active">{{ $page }}</a>
                    @else
                        <a href="{{ $url }}" class="pagination-btn">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next Page --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="pagination-btn">
                <i class="fas fa-chevron-right"></i>
            </a>
        @else
            <button class="pagination-btn opacity-50 cursor-not-allowed">
                <i class="fas fa-chevron-right"></i>
            </button>
        @endif
    </div>
@endif
