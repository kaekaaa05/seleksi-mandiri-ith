@php
    $props = [''];
@endphp

@php
    $defaultClass = 'NPE-BoxWrapper bg-base-100 rounded-md shadow-md';
@endphp

<div {{ $attributes->merge(['class' => $defaultClass]) }}>
    {{ $slot }}
</div>
