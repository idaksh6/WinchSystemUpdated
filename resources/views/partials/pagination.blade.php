<nav
    class="flex flex-row flex-nowrap justify-between md:justify-center items-center font-oswald font-semibold"
    aria-label="Pagination">
    @if ($paginator->hasPages())
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <div
                class="flex w-10 h-10 mr-1 justify-center items-center rounded-full bg-white text-black bg-gray-lighter"
                title="No more pages">
                <i class="fa fa-caret-left"></i>
            </div>
        @else
            <a href="{{ $paginator->previousPageUrl() }}"
               class="flex w-10 h-10 mr-1 justify-center items-center rounded-full bg-white text-black "
               title="Previous Page">
                <i class="fa fa-caret-left"></i>
            </a>
        @endif

        {{-- Pagination Elements --}}
        @foreach ($elements as $element)
            {{-- "Three Dots" Separator --}}
            @if (is_string($element))
                <div class="disabled"><span>...</span></div>
            @endif

            {{-- Array Of Links --}}
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <a href="{{ $url }}"
                           class="flex w-10 h-10 mx-1 justify-center items-center rounded-full text-white bg-green"
                           title="Page {{$page}}">
                            {{ $page }}
                        </a>
                    @else
                        <a href="{{ $url }}"
                           class="flex w-10 h-10 mx-1 justify-center items-center rounded-full bg-white text-black"
                           title="Page {{$page}}">
                            {{ $page }}
                        </a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}"
               class="flex w-10 h-10 mr-1 justify-center items-center rounded-full bg-white text-black"
               title="Next Page">
                <i class="fa fa-caret-right"></i>
            </a>
        @else
            <div
                class="flex w-10 h-10 mr-1 justify-center items-center rounded-full bg-white text-black bg-gray-lighter"
                title="No more pages">
                <i class="fa fa-caret-right"></i>
            </div>
        @endif

    @endif
</nav>
