@php
    $props = ['label', 'description', 'error', 'disabled']; // Props tambahan, sisanya atribut input biasa (Slot -> Isi Icon)
@endphp

@php
    $disabled = $attributes->get('disabled');
    $error = strval($attributes->get('error'));
    $iconable = $attributes->has('iconable');
    $defaultClass = 'NPE-Input-Text w-full bg-surface-200/80 border rounded-lg px-3 py-2 my-1 text-black border-base-300 focus:outline-primary focus:bg-white-fix focus:text-black-fix '
    . (strlen($error) > 1 ? 'border-danger-300/80 text-red-500/80 focus:ring-danger' : ' ');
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
        class="w-full"
        x-bind:class="icon ? 'relative' : ''"
        x-data="{ icon: false }"
    >
        <input
            {{ $attributes->merge($defaultClass)->merge([
                'type' => 'text',
                'autocomplete' => 'one-time-code',
            ]) }}
            x-bind:class="icon ? 'pr-10' : ''"
            x-on:focus="focus = true"
            x-on:blur="focus = false"
        />

        @if ($slot->isNotEmpty())
            <div
                class="absolute inset-y-0 right-0 flex items-center mx-3 text-xl {{ $iconable ? '' : 'pointer-events-none'}} {{ $disabled ? 'text-gray-100/80' : 'text-primary/90' }} {{ strlen($error) > 1 ? 'text-danger-300/80' : '' }}"
                x-init="icon = true"
            >
                {{ $slot }}
            </div>
        @endif
    </span>

    @if (isset($error) && strlen($error) > 1)
        <span class="text-xs text-danger-300/80 my-1">{{ $error }}</span>
    @endif

</x-stack>
