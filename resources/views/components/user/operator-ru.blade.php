<x-user-layout {{ $attributes }}>
    <x-slot name="title">
        {{ $title ?? 'Dashboard' }}
    </x-slot>

    <x-slot name="description">
        {{ $description ?? 'Website Pendaftaran Mahasiswa Baru Institut Teknologi Habibie untuk Peserta SM' }}
    </x-slot>

    <x-slot name="keywords">
        {{ $keywords ?? 'Institut Teknologie Habibie, ITH, Pendaftaran Mahasiswa ITH, Admission ITH, Peserta SM' }}
    </x-slot>

    <x-slot name="sidebar">
        <x-sidebar.menu
            icon="ph ph-chart-bar"
            label="Dashboard"
            routeName="operator.ru.dashboard"
        />
        <x-sidebar.menu
            icon="ph ph-seal-check"
            label="Verifikasi Data"
            routeName="operator.ru.verifications"
        />
        <x-sidebar.menu
            icon="ph ph-graduation-cap"
            label="Kelola Camaba"
            routeName="operator.ru.participants"
        />
        <x-sidebar.menu
            icon="ph ph-student"
            label="Kelola Mahasiswa"
            routeName="operator.ru.students"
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
