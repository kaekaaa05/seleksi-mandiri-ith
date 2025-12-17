@php
    $props = ['degraded'];
@endphp

@php
    $defaultClass = 'text-black mb-auto';
    $degraded = $attributes->get('degraded');
    $attributes = $attributes->except($props);
@endphp


<x-group
    x-data="{ degraded: {{ $degraded ? 'true' : 'false' }} }"
    x-bind:class="degraded ? '[&>span]:w-full' : 'max-md:[&>span]:w-full'"
    class="items-start w-0 min-w-full NPE-Record"
>
    <span class="w-1/3 font-semibold">
        {{ $label }}
    </span>

    <x-group
        {{ $attributes->twMerge($defaultClass) }}
        x-bind:class="degraded ? 'w-full' : 'flex-1'"
    >
        <span
            x-bind:class="degraded ? 'hidden' : 'max-md:hidden'"
            class="mb-auto"
        >
            :
        </span>
        <span
            class="flex-1"
            x-bind:class="degraded ? '' : 'md:ms-2'"
        >
            {{ $slot }}
        </span>
    </x-group>

</x-group>
