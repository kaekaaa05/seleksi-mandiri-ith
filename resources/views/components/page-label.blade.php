@php
    $defaultClass = 'text-ellipsis bg-warning-100 w-full text-warning-400 p-3 rounded-md space-x-1 shadow-md max-md:text-sm';
@endphp


<x-group {{ $attributes->merge([
    'class' => $defaultClass,
]) }}>
    <i class="mb-auto mt-0.5 ph ph-warning-circle text-xl"></i>
    <x-stack class="flex-1 h-full">
        <span class="w-full font-bold">{{ $text }}</span>
        {{ $slot }}
    </x-stack>
</x-group>
