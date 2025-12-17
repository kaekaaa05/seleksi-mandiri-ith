{{-- Attribute: icon, label, routeName --}}
{{-- Slot: submenu --}}

{{-- Peringatan! -> jangan panggil attribute routeName dari component ini (menu.blade) ketika memiliki submenu --}}

@php
    $isActive = false;
    $thisHref = '';

    if (isset($routeName)) {
        $isActive = strpos(Route::currentRouteName(), $routeName) !== false;
        $thisHref = route($routeName);
    }
@endphp

<x-stack
    class="NPE-Sidemenu w-[90%] select-none transition-all duration-150 ease-in-out overflow-hidden"
    x-bind:class="showSidebar ? '' : ' max-md:hidden'"
    x-transition:enter="duration-50 hidden"
    x-data="{
        isActive: false,
        collapsed: false,
    }"
    x-init="if ({{ $isActive ? 'true' : 'false' }}) {
        isActive = true
    }"
>
    @isset($routeName)
        <a
            class="w-full"
            wire:navigate
            x-bind:href="isActive ? '#' : '{{ $thisHref }}'"
            x-bind:class="isActive ? 'pointer-events-none' : ''"
        >
        @endisset

        <x-group
            class="NPE-Sidebar-Menu-inner relative h-16 text-base-300 w-full rounded-l-lg items-center space-x-4 py-2 px-6 font-bold flex-nowrap"
            x-bind:class="isActive ? 'bg-secondary-100 text-primary' : 'hover:bg-secondary-100 hover:text-primary'"
            x-on:click="{{ isset($submenu) ? 'collapsed = !collapsed' : '' }}"
        >
            <i class="ph {{ $icon }} text-2xl"></i>
            <span
                class="NPE-Sidebar-Item-Label ms-4 flex-1 will-change-transform transition-transform whitespace-nowrap"
                x-show="showSidebar"
                x-transition:enter="opacity-0"
                x-transition:enter-start="opacity-0 ease-in duration-250 "
                x-transition:enter-end="opacity-100"
            >
                {{ $label }}
            </span>

            @isset($submenu)
                <x-button
                    onclick="event.cancelBubble = true"
                    class="p-0 w-fit h-fit bg-transparent hover:bg-transparent text-base-300"
                    x-on:click="collapsed = !collapsed"
                    x-bind:class="isActive ? 'text-primary' : 'hover:text-primary hover:font-extrabold'"
                >
                    <i
                        class="ph ph-caret-up text-xl font-bold transition-transform duration-150 ease-in-out"
                        x-bind:class="collapsed ? 'rotate-180' : ''"
                    >
                    </i>
                </x-button>
            @endisset

            <div
                class="absolute bg-primary w-[6px] h-full top-0 right-0 rounded-l-lg"
                x-show="isActive"
                x-cloak
            >
            </div>
        </x-group>

        @isset($routeName)
        </a>
    @endisset

    @isset($submenu)
        <x-stack
            class="mt-2 [&>a>button]:py-2 overflow-hidden"
            x-bind:class="showSidebar ? 'ms-8' : 'ms-4'"
            x-show="collapsed"
            x-cloak
        >
            {{ $submenu }}
        </x-stack>
    @endisset

</x-stack>
