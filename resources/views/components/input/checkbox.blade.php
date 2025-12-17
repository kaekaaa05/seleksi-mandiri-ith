@php
    $disabled = $attributes->get('disabled');
    $error = strval($attributes->get('error'));

    $defaultClass = 'peer h-6 w-6 shrink-0 appearance-none rounded-md border-2 border-primary bg-white-fix checked:bg-primary focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 '
    . (strlen($error) > 1 ? 'border-danger-300/80' : 'border-primary');
@endphp

<x-group
    class="relative flex items-center"
    x-data="{ focus: false }"
    x-on:click.away="focus = false"
>
    <input
        {{-- PERBAIKAN: Menggunakan class() untuk variabel string --}}
        {{ $attributes->class([$defaultClass])->merge([
            'type' => 'checkbox',
            'autocomplete' => 'one-time-code',
        ]) }}
        x-ref="inputCheckbox"
        x-on:focus="focus = true"
        x-on:blur="focus = false"
    />

    <i
        class="absolute mx-1 ph ph-check text-white-fix font-extrabold hidden peer-checked:block pointer-events-none">
    </i>

    @isset($label)
        <label
            class="ml-2 text-sm font-medium cursor-pointer select-none"
            x-bind:class="focus ? 'text-primary' : 'text-black/70'"
            for="{{ $attributes->get('id') }}"
        >
            {{ $label }}
        </label>
    @endisset
</x-group>

@if (isset($error) && strlen($error) > 1)
    <span class="text-xs text-danger-300/80 my-1">{{ $error }}</span>
@endif
