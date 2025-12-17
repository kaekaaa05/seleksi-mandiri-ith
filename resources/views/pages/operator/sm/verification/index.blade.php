<x-user.operator-sm x-data="{
    editingUser: false,
    showUser: false,
    selectedUser: null,
    editUser(userID) {
        this.selectedUser = userID
        this.editingUser = true
    },
    showUser(userID) {
        this.selectedUser = userID
        this.showUser = true
    },
}">
    <x-stack class="w-full gap-y-3 max-md:p-7">
        <x-box-wrapper class="section-box">
            <x-group class="justify-between w-full gap-4">
                <x-text class="text-2xl font-bold text-primary md:text-3xl">
                    Verifikasi Data
                </x-text>
                <div class="flex gap-2">
                    <x-button
                        class="gap-3 px-3 bg-green-600 hover:bg-green-700 text-white-fix"
                        x-on:click="$wire.exportExcelFilteredData()"
                    >
                        <i class="text-2xl ph ph-file-xls"></i>
                        <span>Export Data</span>
                    </x-button>
                </div>
            </x-group>
        </x-box-wrapper>

        <x-box-wrapper class="w-full p-10 shadow-xl">
            <x-stack class="w-full gap-y-3">
                <span class="text-3xl font-semibold text-primary">Daftar Peserta Lulus</span>
                @livewire('tables.operator.sm.verification.Listparticipant')
            </x-stack>
        </x-box-wrapper>
    </x-stack>

    <x-modal.form
        title="Edit Data Peserta Lulus"
        titleClass="bg-info-100"
        submitLabel="Tambah"
        model="editingUser"
        action=""
    >
        <x-grid class="w-full grid-cols-2 gap-x-3 max-md:grid max-md:grid-cols-1">
            <x-stack class="w-full">
                <x-input.text
                    disabled
                    label="Nama Lengkap"
                />
                <x-select label="Program Studi Yang Dilulusi" />
                <x-select label="Golongan UKT" />
            </x-stack>
            <x-stack>
                <x-input.text
                    label="Nomor Ujian"
                    disabled
                />
                <x-select label="Status Verifikasi Data" />
            </x-stack>
        </x-grid>

    </x-modal.form>


</x-user.operator-sm>
