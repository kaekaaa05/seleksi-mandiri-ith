@if ($paginator->hasPages())
    <x-group
        role="navigation"
        aria-label="Pagination Navigation"
        class="items-center w-full justify-center my-6 md:space-x-4"
    >

        @if ($paginator->onFirstPage())
            <x-button
                class="font-light text-sm px-4 md:space-x-2"
                disabled
            >
                <i class="ph ph-arrow-left text-lg font-extrabold"></i>
                <span class="max-md:hidden">
                    Sebelumnya
                </span>
            </x-button>
        @else
            <a
                wire:navigate
                href="{{ $paginator->previousPageUrl() }}"
                rel="prev"
            >
                <x-button class="font-light text-sm px-4 md:space-x-2  text-white-fix">
                    <i class="ph ph-arrow-left text-lg font-extrabold"></i>
                    <span class="max-md:hidden">
                        Sebelumnya
                    </span>
                </x-button>
            </a>
        @endif

        @foreach ($elements as $element)
            @if (is_array($element) && count($element) > 6)
                <x-group class="items-center max-md:mx-2 max-md:space-x-4">
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <x-button class="font-light text-sm px-4 md:px-4 text-white-fix">
                                <span>
                                    {{ $page }}
                                </span>
                            </x-button>
                        @elseif ($page == $paginator->lastPage())
                            <a
                                wire:navigate
                                href="{{ $url }}"
                                class="font-light text-sm md:px-4 hover:text-primary hover:font-bold"
                            >
                                <span>
                                    {{ $page }}
                                </span>
                            </a>
                        @elseif ($page == 1)
                            <a
                                wire:navigate
                                href="{{ $url }}"
                                class="font-light text-sm md:px-4 hover:text-primary hover:font-bold"
                            >
                                <span>
                                    {{ $page }}
                                </span>
                            </a>
                        @elseif (abs($page - $paginator->currentPage()) <= 3)
                            <a
                                wire:navigate
                                href="{{ $url }}"
                                class="font-light text-sm md:px-4 hover:text-primary hover:font-bold max-sm:hidden"
                            >
                                <span>
                                    {{ $page }}
                                </span>
                            </a>
                        @elseif ($page == $paginator->currentPage() - 4 || $page == $paginator->currentPage() + 4)
                            <span>
                                ...
                            </span>
                        @endif
                    @endforeach
                </x-group>
            @else
                <x-group class="items-center max-md:mx-4 max-md:space-x-4">
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <x-button class="font-light text-sm px-4 text-white-fix">
                                <span>
                                    {{ $page }}
                                </span>
                            </x-button>
                        @else
                            <a
                                wire:navigate
                                href="{{ $url }}"
                                class="font-light text-sm md:px-4"
                            >
                                <span>
                                    {{ $page }}
                                </span>
                            </a>
                        @endif
                    @endforeach
                </x-group>
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a
                wire:navigate
                href="{{ $paginator->nextPageUrl() }}"
                rel="next"
            >
                <x-button class="font-light text-sm px-4 md:space-x-2 text-white-fix">
                    <span class="max-md:hidden">
                        Selanjutnya
                    </span>
                    <i class="ph ph-arrow-right text-lg font-extrabold"></i>
                </x-button>
            </a>
        @else
            <x-button
                class="font-light text-sm px-4 space-x-2"
                disabled
            >
                <span class="max-md:hidden">
                    Selanjutnya
                </span>
                <i class="ph ph-arrow-right text-lg font-extrabold"></i>
            </x-button>
        @endif
    </x-group>
@endif
