@php
    $status = $attributes->get('status', '0');
    $borderActive = $attributes->has('borderActive') ?? false;
    $disabled = $attributes->has('disabled') ?? false;
@endphp

<x-box-wrapper
    {{-- {{ $attributes }} --}}
    class="p-4 md:p-10 {{ $disabled ? 'bg-surface-200 border border-gray-500' : '' }} {{ $borderActive ? 'border border-primary-100' : ''}}"
>
    <x-stack class="w-full gap-y-3 {{ $disabled ? 'text-base-300' : '' }}">
        <img
            src='{{ asset($img) }} '
            class="mx-auto {{ $disabled ? 'grayscale opacity-40 brightness-130' : '' }}"
        >
        <span
            class="font-semibold text-2xl {{ $disabled ? 'text-base-300' : 'text-primary' }}">{{ $bankTitle }}</span>
        <x-group class="w-full gap-2 max-md:[&>*]:w-full">
            <x-group class="mb-auto">
                <span>Virtual Account Kamu</span>
                <span>:</span>
            </x-group>
            <span class="flex-1 lg:text-end">
                {{ $virtualNumber }}
            </span>
        </x-group>
        @isset($nominal)
            <x-group class="w-full gap-2 max-md:[&>*]:w-full">
                <x-group class="mb-auto">
                    <span>Nominal</span>
                    <span>:</span>
                </x-group>
                <x-group class="flex-1 space-x-1 lg:text-end lg:justify-end">
                    @if ($status == '1')
                        <span class="text-success font-bold">(Terbayar)</span>
                    @endif
                    <span>{{ $nominal }}</span>
                </x-group>
            </x-group>
        @endisset
        <div class="w-full h-[0.1rem] bg-surface-300"></div>
        <x-grid class="w-full gap-x-3 grid-cols-2 max-md:grid max-lg:grid-cols-1">
            <span
                class="font-semibold mt-5 text-xl {{ $disabled ? 'text-base-300' : 'text-primary' }}"
            >Tata Cara Pembayaran</span>
            {{ $slot }}
        </x-grid>
    </x-stack>
</x-box-wrapper>
