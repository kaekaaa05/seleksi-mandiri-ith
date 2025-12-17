@php
    $props = ['radius', 'justify', 'color'];
@endphp

@php
    $radius = $attributes->get('radius', 'md');
    $justify = $attributes->get('justify', 'center');
    $color = $attributes->get('color', 'white');

    $type = $attributes->get('type', 'button');

    $disabledClass = 'bg-surface-200 hover:bg-surface-200/90 text-gray-300/50 cursor-not-allowed';

    $defaultClass = 'NPE-Button flex h-11 my-1 px-8 items-center focus:outline-primary font-semibold bg-primary text-white transition-all duration-50 ease-in-out ' . ' rounded-' . $radius . ' justify-' . $justify;

    $attributes = $attributes->except($props);
@endphp

<button {{ $attributes->merge([
    'class' => 'px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition'
]) }}>
    {{ $slot }}
</button>
