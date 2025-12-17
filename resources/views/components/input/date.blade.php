@props([
    'placeholder' => 'Pilih Tanggal',
])

@php
    $props = ['label', 'description', 'error', 'disabled']; // Props tambahan, sisanya atribut input biasa (Slot -> Isi Icon)
@endphp

@php
    $disabled = $attributes->get('disabled');
    $label = strval($attributes->get('label'));
    $error = strval($attributes->get('error'));
    $defaultClass = 'NPE-Input-Date w-full bg-surface-200/80 border rounded-lg px-3 pr-10 py-2 my-1 text-black focus:outline-primary focus:border-transparent focus:bg-white-fix focus:text-black-fix cursor-pointer border-base-300 ' . (strlen($error) > 1 ? 'border-danger-300/80 text-red-500/80 focus:ring-danger' : ' ');
@endphp

<x-stack
    class="w-full"
    x-data="{ focus: false }"
>
    @isset($label)
        <label
            class="font-semibold"
            x-bind:class="focus ? 'text-primary' : 'text-black/70'"
            for="{{ $attributes->get('id') }}"
        >
            {{ $label }}

            @if ($attributes->get('required'))
                <span class="text-danger-300">*</span>
            @endif

        </label>
    @endisset

    @isset($description)
        <span class="text-xs text-black/50">{{ $description }}</span>
    @endisset

    <span
        class="w-full relative"
        x-data="{ icon: false }"
    >
        <input
            {{ $attributes->merge($defaultClass)->merge([
                'placeholder' => $placeholder,
                'type' => 'text',
                'data-type' => 'date',
                'autocomplete' => 'one-time-code',
            ]) }}
            x-on:focus="() => {
                focus = true
                if (typeof modalInputPicker !== 'undefined') {
                    modalInputPicker = true
                }
            }"
            x-on:blur="() => {
                focus = false
                if (typeof modalInputPicker !== 'undefined') {
                    modalInputPicker = false
                }
            }"
            x-ref="dateInput"
            x-data="inputDate($refs.dateInput)"
        />

        <button
            class="absolute inset-y-1/2 my-auto right-0 flex rounded-lg p-1 items-center mx-3 text-xl h-fit hover:bg-primary hover:text-white-fix pointer-events-none {{ $disabled ? 'text-gray-100/80' : 'text-primary/90' }} {{ strlen($error) > 1 ? 'text-danger-300/80' : '' }}"
            type="button"
        >
            <i class="ph ph-calendar-blank"></i>
        </button>
    </span>

    @if (isset($error) && strlen($error) > 1)
        <span class="text-xs text-danger-300/80 my-1">{{ $error }}</span>
    @endif

</x-stack>

@once
    @push('styles')
        @vite('resources/sass/components/input.date.scss')
    @endpush
@endonce
