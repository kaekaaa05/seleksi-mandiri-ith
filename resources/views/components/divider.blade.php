@php
    $isVertical = $attributes->has('vertical') ?? false;
@endphp

<div class="NPE-Divider-root w-full">
    @if ($isVertical)
        <div {{ $attributes->merge('NPE-Divider-vertical border border-black')}}></div>
    @else
        <div {{ $attributes->merge('NPE-Divider-horizontal border border-black')}}></div>
    @endif
</div>
