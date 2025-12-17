<x-user.operator-ru x-data="{
    editTable: false,
    editUser(userID) {
        this.selectedUser = userID
        this.editTable = true
    },
}">

    <x-stack class="panel-root">
        <x-box-wrapper class="section-box">
            <x-group class="w-full justify-between gap-4">
                <x-text class="text-2xl font-bold text-primary md:text-3xl">
                    Verifikasi Data
                </x-text>
                <div class="flex gap-2">
                    <x-button
                        class="bg-green-600 hover:bg-green-700 gap-3 text-white-fix px-3"
                        x-on:click="$wire.exportExcelFilteredData()"
                    >
                        <i class="ph ph-file-xls text-2xl"></i>
                        <span>Export Data</span>
                    </x-button>
                    <x-button
                        class="bg-red-600 hover:bg-red-700 gap-3 text-white-fix px-3"
                        x-on:click="$wire.exportExcelNotVerif()"
                    >
                        <i class="ph ph-file-xls text-2xl"></i>
                        <span>Camaba Belum Daftar Ulang</span>
                    </x-button>
                </div>
            </x-group>
        </x-box-wrapper>

        <x-box-wrapper class="section-box">

            <x-stack class="gap-y-3">

                <span class="text-2xl font-semibold text-primary">
                    Daftar Camaba Registrasi Ulang
                    Jalur Nasional
                </span>

                <x-group
                    grow
                    class="w-full gap-x-2"
                >
                    <x-group
                        class="justify-between w-full px-4 py-2 border rounded-lg border-primary"
                    >
                        <span class="font-semibold text-primary">Jumlah Camaba SNBP</span>
                        <span class="text-accent-100">{{ $snbpCount }}</span>
                    </x-group>

                    <x-group
                        class="justify-between w-full px-4 py-2 border rounded-lg border-primary"
                    >
                        <span class="font-semibold text-primary">Jumlah Camaba SNBPT</span>
                        <span class="text-accent-100">{{ $snbtCount }}</span>
                    </x-group>
                </x-group>

                <x-group
                    grow
                    class="w-full gap-x-2"
                >
                    <x-group
                        class="justify-between w-full px-4 py-2 border rounded-lg border-primary"
                    >
                        <span class="font-semibold text-primary">Jumlah Camaba Data
                            Diverifikasi</span>
                        <x-group class="gap-x-1">
                            <span class="text-accent-100">{{ $verifiedDocuments }}</span>
                            <span class="text-accent-100">/</span>
                            <span class="text-base-300">{{ $snbpCount + $snbtCount }}</span>
                        </x-group>
                    </x-group>

                    <x-group
                        class="justify-between w-full px-4 py-2 border rounded-lg border-primary"
                    >
                        <span class="font-semibold text-primary">Jumlah Belum Penentuan UKT</span>
                        <x-group class="gap-x-1">
                            <span class="text-accent-100">{{ $verifiedTuition }}</span>
                            <span class="text-accent-100">/</span>
                            <span class="text-base-300">{{ $snbpCount + $snbtCount }}</span>
                        </x-group>
                    </x-group>
                </x-group>
                @livewire('tables.operator.ru.verification.listparticipant')
            </x-stack>
        </x-box-wrapper>
    </x-stack>
    <x-modal.form
        title="Edit Camaba Registrasi Ulang"
        titleClass="bg-info-100"
        model="editTable"
        submitLabel="Edit"
    >
        <x-grid class="w-full grid-cols-2 gap-x-3 max-md:grid max-md:grid-cols-1">
            <x-stack class="w-full">
                <x-select label="Nama Lengkap" />
                <x-select label="Program Studi Yang Dilulusi" />
                <x-select label="Golongan UKT" />
            </x-stack>
            <x-stack>
                <x-select label="Nomor Ujian" />
                <x-select label="Status Verifikasi Data" />
            </x-stack>
        </x-grid>
        </x-base-modal>


</x-user.operator-ru>
