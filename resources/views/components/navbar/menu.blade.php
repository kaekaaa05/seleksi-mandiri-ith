@php
    $isActive = false;
    $thisHref = '';

    if (isset($routeName)) {
        $isActive = strpos(Route::currentRouteName(), $routeName) !== false;
        $thisHref = route($routeName);
    }
@endphp

<a
    class="NPE-Navbar-menu flex flex-col relative h-full justify-center items-center select-none 
    {{ $isActive ? 'text-primary cursor-default' : 'text-base-300 hover:cursor-pointer hover:text-primary-100' }}"
    @isset($routeName)
        @if (!$isActive)
            href="{{ $thisHref }}"
            wire:navigate
        @endif
    @endisset
>
    <span class="px-3 md:px-5 font-semibold text-lg">
        {{ $label }}
    </span>
    <x-divider
        class="w-full rounded-t-xl border pb-[0.12rem] bg-primary border-primary absolute bottom-0 {{ $isActive ? 'max-md:hidden' : 'hidden' }}"
    />
</a>
