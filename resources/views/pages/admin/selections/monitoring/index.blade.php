<x-user.admin x-data="{
    selected: {
        id: null,
        status_pembayaran: null,
        nomor_ujian: null,
        nama_lengkap: null,
        id_jenis_pendaftaran: null,
        pilihan_1: null,
        pilihan_2: null,
        pilihan_3: null,
        pilihan_4: null,
        gelombang: null,
        nik: null,
        email: null,
    },
    editModal: false,
    deleteModal: false,

    edit(id, status_pembayaran, nomor_ujian, nama_lengkap, id_jenis_pendaftaran, pilihan_1, pilihan_2, pilihan_3, pilihan_4, gelombang, nik, email) {
        this.selected.id = id;
        this.selected.status_pembayaran = status_pembayaran;
        this.selected.nomor_ujian = nomor_ujian;
        this.selected.nama_lengkap = nama_lengkap;
        this.selected.id_jenis_pendaftaran = id_jenis_pendaftaran;
        this.selected.pilihan_1 = pilihan_1;
        this.selected.pilihan_2 = pilihan_2;
        this.selected.pilihan_3 = pilihan_3;
        this.selected.pilihan_4 = pilihan_4;
        this.selected.gelombang = gelombang;
        this.selected.nik = nik;
        this.selected.email = email;
        this.editModal = true;
    },

    remove(id) {
        this.selected.id = id;
        this.deleteModal = true;
    }


}">
    <x-stack class="panel-root">

        <x-box-wrapper class="section-box">
            <x-group class="justify-between w-full gap-4">
                <x-text class="text-2xl font-bold text-primary md:text-3xl">
                    Monitoring Peserta
                </x-text>
                <div class="flex gap-2">
                    <x-button
                        class="gap-3 px-3 bg-green-600 hover:bg-green-700 text-white-fix"
                        x-on:click="$wire.exportParticipant()"
                    >
                        <i class="text-2xl ph ph-file-xls"></i>
                        <span>Export Data</span>
                    </x-button>
                    {{-- <x-button
                        class="space-x-4 bg-transparent border hover:bg-primary-100 text-primary border-primary hover:text-white md:rounded-lg"
                        x-on:click="$wire.assignBulkClass()"
                    >
                        <x-text>Assign Class</x-text>
                        <x-mini-loader wire:loading />
                    </x-button> --}}
                    <x-button
                        class="space-x-4 bg-transparent border hover:bg-primary-100 text-primary border-primary hover:text-white md:rounded-lg"
                        x-on:click="$wire.updatePayments()"
                    >
                        <x-text>Perbarui Pembayaran</x-text>
                        <x-mini-loader wire:loading />
                    </x-button>
                </div>
            </x-group>
        </x-box-wrapper>

        <x-box-wrapper class="section-box">

            <x-stack class="w-full space-y-3">
                <x-group class="w-full max-md:space-y-2 max-md:[&>*]:w-full min-h-12">
                    <h1 class="text-2xl font-bold text-primary">
                        Peserta Ujian
                    </h1>
                </x-group>

                <livewire:tables.admin.selections.monitoring :key="$table_peserta_ujian" />

            </x-stack>
        </x-box-wrapper>

    </x-stack>


    {{-- Modal Edit User --}}
    <x-modal.form
        title="Edit Peserta"
        submitLabel="Edit"
        model="editModal"
        x-on:submit.prevent="() => {
            $wire.updatePeserta(selected);
            close();
        }"
    >
        <x-grid class="w-full gap-3 md:grid-cols-2">
            <x-select
                label="Status Uang Ujian"
                placeholder="Pilih Status Uang Ujian"
                required
                x-model="selected.status_pembayaran"
                :data="[
                    [
                        'value' => 'paid',
                        'label' => 'LUNAS',
                    ],
                    [
                        'value' => 'not_paid',
                        'label' => 'BELUM LUNAS',
                    ],
                ]"
            />
            <x-input.text
                label="Nomor Ujian"
                required
                x-model="selected.nomor_ujian"
            />
            <x-input.text
                label="Nama Lengkap"
                placeholder="Nama Lengkap Peserta"
                required
                x-model="selected.nama_lengkap"
            />
            <x-select
                label="Gelombang"
                :data="Options::waveExam()"
                x-model="selected.gelombang"
                required
            />
            <x-select
                label="Pilihan 1"
                x-model="selected.pilihan_1"
                required
                :data="Options::studyProgram()"
            />
            <x-select
                label="Pilihan 2"
                x-model="selected.pilihan_2"
                :data="Options::studyProgram()"
            />
            <x-select
                label="Pilihan 3"
                x-model="selected.pilihan_3"
                required
                :data="Options::studyProgram()"
            />
            <x-select
                label="Pilihan 4"
                x-model="selected.pilihan_4"
                :data="Options::studyProgram()"
            />
            <x-select
                label="Jenis Pendaftaran"
                :data="Options::typeOfSmRegistration()"
                x-model="selected.id_jenis_pendaftaran"
                required
            />
            <x-input.password
                label="Password"
                placeholder="Password"
                wire:model="password"
                autocomplete="current-password"
                x-model="selected.password"
            />
            <x-input.text
                label="NIK"
                required
                x-model="selected.nik"
            />
            <x-input.text
                label="Email"
                required
                x-model="selected.email"
            />
        </x-grid>
    </x-modal.form>

    {{-- Modal Hapus User --}}
    <x-modal.delete
        model="deleteModal"
        title="Hapus Peserta?"
        x-on:submit.prevent="() => {
            $wire.delete(selected.id); 
            close()
        }"
    />

</x-user.admin>
