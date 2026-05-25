<style>
    .my-pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 24px;
        gap: 12px;
        flex-wrap: wrap;
    }

    .my-pagination a, .my-pagination span {
        padding: 10px 16px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        text-decoration: none;
        color: #4a5568;
        font-size: 14px;
        font-weight: 600;
        transition: all 0.3s ease;
        cursor: pointer;
        background: #ffffff;
        min-width: 44px;
        text-align: center;
    }

    .my-pagination a:hover:not(.disabled):not(.current), .my-pagination span:hover:not(.disabled):not(.current) {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-color: transparent;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
    }
    
    .my-pagination .current {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-color: transparent;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
    }
    
    .my-pagination .disabled {
        opacity: 0.5;
        cursor: not-allowed;
        background: #f7fafc;
    }
    
    
</style>

@if ($paginator->hasPages())
    <div class="my-pagination">
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <span class="disabled">← Previous</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}">← Previous</a>
        @endif

        {{-- Pagination Elements --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="dots">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="numbers current">{{ $page }}</span>
                    @else
                        <a class="numbers" href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next">Next →</a>
        @else
            <span class="disabled">Next →</span>
        @endif
    </div>
@endif