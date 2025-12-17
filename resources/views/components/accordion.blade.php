@php
    $label = $attributes->get('label');
    $attributes = $attributes->except('label');
@endphp

<x-stack
    {{ $attributes->merge('NPE-Accordion-root w-full shadow-md bg-surface-100 rounded-xl overflow-y-hidden') }}
    x-data="{
        open: false,
        toggle() {
            this.open = !this.open;
        }
    }"
>
    <x-group
        class="w-full justify-between items-center text-primary font-bold min-h-10 px-5 py-4 hover:text-accent-100 cursor-pointer z-[10] md:text-xl"
        x-on:click="toggle()"
    >
        <x-group class="flex-1">
            {{ $label }}
        </x-group>

        <x-group class="gap-3 justify-end">
            @isset($action)
                {!! $action !!}
            @endisset
            <i
                class="ph-bold ph-caret-down text-2xl transition-all duration-150 transform"
                x-bind:class="{
                    'rotate-180': open,
                }"
            >
            </i>
        </x-group>
    </x-group>

    <section
        class="w-full transition-all  z-[0]"
        x-show="open"
        x-transition:enter="transition-transform ease-out duration-300"
        x-transition:enter-start="transform -translate-y-10 opacity-0"
        x-transition:enter-end="transform translate-y-0 opacity-100"
        x-transition:leave="transform ease-out opacity-0 duration-300"
        x-transition:leave-end="transform -translate-y-10"
    >
        <x-stack class="w-full p-5 z-[0]">
            {{ $slot }}
        </x-stack>
    </section>

</x-stack>
