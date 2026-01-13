@if ($paginator->hasPages())
<nav class="flex items-center justify-between mt-4" role="navigation">

    {{-- Previous --}}
    @if ($paginator->onFirstPage())
        <span class="px-3 py-2 text-sm text-gray-400 bg-gray-100 rounded-lg flex items-center">
            ‹ Prev
        </span>
    @else
        <button
            wire:click="previousPage"
            wire:loading.attr="disabled"
            class="px-3 py-2 text-sm bg-white border rounded-lg hover:bg-gray-100 flex items-center">
            ‹ Prev
        </button>
    @endif

    {{-- Pages --}}
    <div class="hidden md:flex space-x-1">
        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="px-3 py-2 text-sm text-gray-400">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="px-3 py-2 text-sm bg-blue-600 text-white rounded-lg">
                            {{ $page }}
                        </span>
                    @else
                        <button
                            wire:click="gotoPage({{ $page }})"
                            class="px-3 py-2 text-sm bg-white border rounded-lg hover:bg-gray-100">
                            {{ $page }}
                        </button>
                    @endif
                @endforeach
            @endif
        @endforeach
    </div>

    {{-- Next --}}
    @if ($paginator->hasMorePages())
        <button
            wire:click="nextPage"
            wire:loading.attr="disabled"
            class="px-3 py-2 text-sm bg-white border rounded-lg hover:bg-gray-100 flex items-center">
            Next ›
        </button>
    @else
        <span class="px-3 py-2 text-sm text-gray-400 bg-gray-100 rounded-lg flex items-center">
            Next ›
        </span>
    @endif

</nav>
@endif
