<x-user-layout {{ $attributes }}>

    <x-slot name="sidebar">
        <x-sidebar.menu
            icon="ph ph-house"
            label="Beranda"
            routeName="participant.ru.home"
        />

        {{-- BARU: Menu Seleksi Mandiri --}}
        <x-sidebar.menu
            icon="ph ph-monitor" {{-- Menggunakan ikon monitor/ujian --}}
            label="Seleksi Mandiri"
            routeName="sm.login_ujian" {{-- 🔥 KOREKSI: Mengarah ke rute login ujian SM --}}
        />
        {{-- END BARU --}}

        <x-sidebar.menu
            icon="ph ph-money"
            label="Pembayaran"
            routeName="participant.ru.payment"
        />
    </x-slot>

    @isset($header)
        <x-slot name="header">
            {{ $header }}
        </x-slot>
    @endisset

    @isset($styles)
        @push('styles')
            {{ $styles }}
        @endpush
    @endisset

    @isset($scripts)
        @push('scripts')
            {{ $scripts }}
        @endpush
    @endisset

    @isset($slot)
        {{ $slot }}
    @endisset

</x-user-layout>
