@php
    $isActive = strpos(Route::currentRouteName(), $routeName) !== false;
@endphp

<a
    class="w-full"
    href="{{ route($routeName) }}"
    wire:navigate
    x-bind:class="{{ $isActive ? 'true' : 'false' }} ? 'pointer-events-none' : 'group'"
>
    <x-button
        class="relative w-full bg-transparent hover:bg-transparent text-base-300 my-0 justify-start"
        x-init="if (!isActive) {
            isActive = {{ $isActive ? 'true' : 'false' }}
        }"
        x-bind:class="{{ $isActive ? 'true' : 'false' }} ? 'cursor-default' : ''"
    >
        <x-group class="{{ $isActive ? 'text-primary' : 'group-hover:text-primary' }} md:flex-nowrap relative">
            <i class="{{ $icon }} text-2xl"></i>
            <span
                class="NPE-Sidebar-Item-Label flex-1 ms-4 md:whitespace-nowrap text-start"
                x-bind:class="safeBattery ? 'md:transition-none' : 'md:will-change-transform md:transition-transform md:duration-250'"
                x-show="showSidebar"
                x-transition:enter="absolute opacity-0 ease-out translate-x-20 "
                x-transition:enter-end="opacity-100"
                x-transition:leave="hidden"
            >
                {{ $label }}
            </span>
        </x-group>
        <div
            class="NPE-SubMenu-Line absolute bg-gray-300/30 w-[3px] h-full top-0 left-0 {{ $isActive ? 'bg-primary active' : '' }}"
            x-bind:class="showSidebar ? 'sm:hidden' : ''"
            x-show="!showSidebar"
            x-transition:enter="transition duration-200"
            x-transition:enter-start="transform -translate-y-full"
            x-transition:enter-end="transform -translate-y-0"
            x-init="if ($el.classList.contains('active')) {
                collapsed = true
            }"
        >
        </div>
    </x-button>
</a>
