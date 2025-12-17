@php
    $props = ['label', 'data', 'description', 'error', 'disabled', 'searchable'];
@endphp

@php
    $placeholder = $attributes->get('placeholder', 'Pilih beberapa opsi...');
    $searchable = $attributes->get('searchable', false);
    $error = strval($attributes->get('error'));
    $required = $attributes->get('required');
    $disabled = $attributes->get('disabled');
    $data = $attributes->get('data', []);
    $label = $attributes->get('label');
    $name = $attributes->get('name');
    $value = $attributes->get('value');

    $defaultClass = 'NPE-Multi-Select relative w-full items-center flex text-start bg-surface-200/80 border rounded-lg px-3 text-black focus:outline-none focus:ring-[1.5px] focus:ring-inset focus:ring-primary focus:border-transparent focus:bg-white-fix focus:text-black-fix hover:cursor-pointer group  ' . ($disabled ? 'bg-gray-100/30 text-gray-100/80 border-gray-200/40 ' : 'border-base-300 focus:ring-primary ') . (strlen($error) > 1 ? 'border-danger-300/80 text-red-500/80 focus:ring-danger' : ' ');
@endphp

<x-stack
    class="w-full mt-2"
    x-data="{ focus: false }"
>

    @isset($label)
        <label
            class="font-semibold {{ $disabled ? 'text-gray-100/90' : '' }}"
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

    <livewire:multi-select
        :data="$data"
        :placeholder="$placeholder"
        :defaultClass="$defaultClass"
        :disabled="$disabled"
        :error="$error"
        :searchable="$searchable"
        :name="$name"
        :value="$value"
        :required="$required"
    />

    @if (isset($error) && strlen($error) > 1)
        <span class="text-xs text-danger-300/80 my-1">{{ $error }}</span>
    @endif

</x-stack>
