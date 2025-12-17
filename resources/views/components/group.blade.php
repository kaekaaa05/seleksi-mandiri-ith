@php
    $props = ['gap', 'justify', 'nowrap', 'grow'];
@endphp

@php
    $gap = $attributes->get('gap', 0);
    $justify = $attributes->get('justify', 'start');

    $isWrapping = $attributes->has('nowrap');
    $isGrowing = $attributes->has('grow');

    $attributes = $attributes->except($props);

    $defaultClass = 'NPE-Group flex items-center gap-' . $gap . ' justify-' . $justify;

    if (! $isWrapping) {
        $defaultClass .= ' flex-wrap';
    }

    if ($isGrowing) {
        $defaultClass .= ' [&>*]:flex-1';
    }
@endphp

<div {{ $attributes->merge(['class' => $defaultClass]) }}>
    {{ $slot }}
</div>
