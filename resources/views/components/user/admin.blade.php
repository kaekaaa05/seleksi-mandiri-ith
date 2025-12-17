<x-user-layout {{ $attributes }}>

    <x-slot name="sidebar">
        <x-sidebar.menu
            icon="ph ph-chart-bar"
            label="Dashboard"
            routeName="admin.dashboard"
        />

        <x-sidebar.menu
            icon="ph ph-user"
            label="Master Data"
        >
            <x-slot name="submenu">
                <x-sidebar.submenu
                    icon="ph ph-users"
                    label="Operator"
                    routeName="admin.masterdata.operator"
                />
                <x-sidebar.submenu
                    icon="ph ph-graduation-cap"
                    label="Camaba SNBP & SNBT"
                    routeName="admin.masterdata.camaba"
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
                    routeName="admin.selections.monitoring"
                />
                <x-sidebar.submenu
                    icon="ph ph-buildings"
                    label="Daftar Kelas"
                    routeName="admin.selections.classes"
                />
                <x-sidebar.submenu
                    icon="ph ph-files"
                    label="Verifikasi Dokumen"
                    routeName="admin.selections.selection-documents"
                />
            </x-slot>
        </x-sidebar.menu>

        <x-sidebar.menu
            icon="ph ph-seal-check"
            label="Verifikasi Data"
            routeName="admin.verifications"
        />
        <x-sidebar.menu
            icon="ph ph-link"
            label="Referensi"
        >
            <x-slot name="submenu">
                <x-sidebar.submenu
                    icon="ph ph-calendar-blank"
                    label="Periode"
                    routeName="admin.references.periode"
                />
                <x-sidebar.submenu
                    icon="ph ph-note-pencil"
                    label="Jenis Pendaftaran"
                    routeName="admin.references.registrationtype"
                />
                <x-sidebar.submenu
                    icon="ph ph-identification-card"
                    label="Tanda Pengenal"
                    routeName="admin.references.badges"
                />
                <x-sidebar.submenu
                    icon="ph ph-money"
                    label="Nominal UKT"
                    routeName="admin.references.nominals"
                />
                <x-sidebar.submenu
                    icon="ph ph-graduation-cap"
                    label="Program Studi"
                    routeName="admin.references.majors"
                />
                <x-sidebar.submenu
                    icon="ph ph-user-circle"
                    label="Referensi Guest"
                    routeName="admin.references.guest"
                />
            </x-slot>
        </x-sidebar.menu>

        <x-sidebar.menu
            icon="ph ph-student"
            label="Kelola Mahasiswa"
            routeName="admin.students"
        />

    </x-slot>

    @isset($header)
        <x-slot name="header">
            {{ $header }}
        </x-slot>
    @endisset

    {{ $slot }}

</x-user-layout>
