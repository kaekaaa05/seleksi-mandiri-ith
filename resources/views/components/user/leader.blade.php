<x-user-layout {{ $attributes }}>
    
    <x-slot name="sidebar">
        <x-sidebar.menu
            icon="ph ph-chart-bar"
            label="Dashboard"
            routeName="leader.dashboard"
        />

        <x-sidebar.menu
            icon="ph ph-user"
            label="Master Data"
        >
            <x-slot name="submenu">
                <x-sidebar.submenu
                    icon="ph ph-graduation-cap"
                    label="Camaba SNBP & SNBT"
                    routeName="leader.masterdata.camaba"
                />
            </x-slot>
        </x-sidebar.menu>

        <x-sidebar.menu
            icon="ph ph-note-pencil"
            label="Seleksi Mandiri"
        >
            <x-slot name="submenu">
                <x-sidebar.submenu
                    icon="ph ph-users-three"
                    label="Monitoring Peserta"
                    routeName="leader.selections.monitoring"
                />
                <x-sidebar.submenu
                    icon="ph ph-buildings"
                    label="Daftar Kelas"
                    routeName="leader.selections.classes"
                />
            </x-slot>
        </x-sidebar.menu>

        <x-sidebar.menu
            icon="ph ph-seal-check"
            label="Verifikasi Data"
            routeName="leader.verifications"
        />

        {{-- <x-sidebar.menu
            icon="ph ph-graduation-cap"
            label="Kelola Camaba"
            routeName="leader.participants"
        /> --}}

        {{-- <x-sidebar.menu
            icon="ph ph-link"
            label="Referensi"
        >
            <x-slot name="submenu">
                <x-sidebar.submenu
                    icon="ph ph-calendar-blank"
                    label="Periode"
                    routeName="leader.references.periode"
                />
                <x-sidebar.submenu
                    icon="ph ph-note-pencil"
                    label="Jenis Pendaftaran"
                    routeName="leader.references.registrationtype"
                />
                <x-sidebar.submenu
                    icon="ph ph-identification-card"
                    label="Tanda Pengenal"
                    routeName="leader.references.badges"
                />
                <x-sidebar.submenu
                    icon="ph ph-money"
                    label="Nominal UKT"
                    routeName="leader.references.nominals"
                />
                <x-sidebar.submenu
                    icon="ph ph-graduation-cap"
                    label="Program Studi"
                    routeName="leader.references.majors"
                />
                <!-- <x-sidebar.submenu
                    icon="ph ph-user-circle"
                    label="Referensi Guest"
                    routeName="leader.references.guest"
                /> -->
            </x-slot>
        </x-sidebar.menu> --}}

    </x-slot>

    @isset($header)
        <x-slot name="header">
            {{ $header }}
        </x-slot>
    @endisset

    {{ $slot }}

</x-user-layout>
