<x-user-layout {{ $attributes }}>

    <x-slot name="description">
        {{ $description ?? 'Website pendaftaran Mahasiswa Baru Institut Teknologi Habibie untuk Peserta SM' }}
    </x-slot>

    <x-slot name="keywords">
        {{ $keywords ?? 'Institut Teknologi Bacharuddin Jusuf Habibie, ITH, Pendaftaran Mahasiswa ITH, Admission ITH, Peserta SM' }}
    </x-slot>

    <x-slot name="sidebar">

        <x-sidebar.menu
            icon="ph ph-chart-bar"
            label="Dashboard"
            routeName="operator.sm.dashboard"
        />

        <x-sidebar.menu
            icon="ph ph-note-pencil"
            label="Verifikasi Data Daftar"
        >
            <x-slot name="submenu">
                <x-sidebar.submenu
                    icon="ph ph-users-three"
                    label="Monitoring Peserta"
                    routeName="operator.sm.exam.monitoring"
                />
                <x-sidebar.submenu
                    icon="ph ph-buildings"
                    label="Daftar Kelas"
                    routeName="operator.sm.exam.list-class"
                />
                <x-sidebar.submenu
                    icon="ph ph-files"
                    label="Verifikasi Dokumen"
                    routeName="operator.sm.verification.document-selection"
                />
            </x-slot>
        </x-sidebar.menu>

        <x-sidebar.menu
            icon="ph ph-seal-check"
            label="Verifikasi Data Lulus"
            routeName="operator.sm.verification"
        />
        
        {{-- <x-sidebar.menu
            icon="ph ph-graduation-cap"
            label="Kelola Camaba"
            routeName="operator.sm.masterdata"
        /> --}}
        {{-- <x-sidebar.menu
            icon="ph ph-student"
            label="Kelola Mahasiswa"
            routeName="operator.sm.students"
        /> --}}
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
