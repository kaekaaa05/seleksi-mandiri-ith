<x-user.leader x-data="{
    createModal: false,
    editModal: false,
    removeModal: false,
    selected: {
        id: null,
        kekerabatan: null,
        nama: null,
        nik: null,
        jenis_kelamin: null,
        tempat_lahir: null,
        tanggal_lahir: null,
        status_pernikahan: null,
        agama: null,
        pendapatan: null,
        profesi: null,
        hidup: null,
    },
    edit(id, kekerabatan, nama, nik, jenis_kelamin, tempat_lahir, tanggal_lahir, status_pernikahan, agama, pendapatan, profesi, hidup) {
        this.selected.id = id;
        this.selected.kekerabatan = kekerabatan;
        this.selected.nama = nama;
        this.selected.nik = nik;
        this.selected.jenis_kelamin = jenis_kelamin;
        this.selected.tempat_lahir = tempat_lahir;
        this.selected.tanggal_lahir = tanggal_lahir;
        this.selected.status_pernikahan = status_pernikahan;
        this.selected.agama = agama;
        this.selected.pendapatan = pendapatan;
        this.selected.profesi = profesi;
        this.selected.hidup = hidup;
        this.editModal = true;
        console.log(this.selected);
    },
    remove(id, nama) {
        console.log(id, nama);
        this.selected.id = id;
        this.selected.nama = nama;
        this.removeModal = true;
    },
    create() {
        this.createModal = true;
        Object.keys(this.selected).forEach(key => {
            this.selected[key] = null;
        });
    },

}">
    <x-slot name="header">
        <x-group class="space-x-2 [&>*]:select-none">
            <a
                class="hover:text-primary"
                href="{{ route('leader.verifications') }}"
                wire:navigate
            >
                Verifikasi Data
            </a>
            <span>
                /
            </span>
            <span class="font-bold text-accent">
                Detail Data Peserta
            </span>
        </x-group>
    </x-slot>

    <x-stack class="panel-root">
        <x-box-wrapper class="section-box">
            <x-group class="justify-between w-full md:gap-3">
                <x-text class="text-2xl font-bold text-primary md:text-3xl">
                    Detail Data Peserta
                </x-text>

                <x-box
                    class="w-full px-3 py-2 font-bold rounded-lg md:w-auto text-black-fix/60"
                    x-bind:class="'bg-warning-200'"
                >
                    Dokumen Belum Diverfikasi
                </x-box>
            </x-group>
        </x-box-wrapper>

        <x-box-wrapper class="section-box">
            <x-stack class="w-full space-y-6">
                <x-group class="justify-between w-full md:gap-3">
                    <x-text class="text-xl font-bold text-primary md:text-2xl">
                        Kekerabatan Peserta
                    </x-text>
                    <x-button
                        class="gap-2 px-3 bg-transparent border rounded-lg text-primary border-primary hover:bg-primary hover:text-white-fix"
                        x-on:click="create()"
                    >
                        <i class="text-xl ph ph-plus"></i>
                        <span>Tambah Kekerabatan</span>
                    </x-button>
                </x-group>


                <livewire:tables.leader.verifications.camaba-kinship 
                    :relatives="$relatives"
                    :key="$table_kinship"
                />

                <x-group class="justify-between w-full md:pt-8">
                    <x-button
                        class="px-4 bg-transparent border rounded-lg text-primary border-primary hover:bg-primary hover:text-white-fix"
                        x-on:click="navigate('{{ route('leader.verifications.detail.contact', ['userID' => $userID]) }}')"
                    >
                        Kembali
                    </x-button>
                    <x-button
                        class="px-4 rounded-lg"
                        x-on:click="navigate('{{ route('leader.verifications.detail.documents', ['userID' => $userID]) }}')"
                    >
                        Selanjutnya
                    </x-button>
                </x-group>
            </x-stack>
        </x-box-wrapper>
    </x-stack>

    <x-modal.form
        title="Tambah Kekerabatan"
        titleClass="bg-info-100"
        :buttonClass="[
            'cancel' => 'hover:bg-info-200 text-info border border-info',
            'submit' => 'bg-info-100 hover:bg-info-200',
        ]"
        model="createModal"
        x-on:submit.prevent="() => {
            $wire.save(selected)
            close()
        }"
    >

        <x-grid class="w-full gap-3 md:grid-cols-2 md:gap-8">
            <x-select
                label="Kekerabatan"
                placeholder="Kekerabatan"
                required
                x-model="selected.kekerabatan"
                :data="Options::relatives()"
            />
            <x-input.text
                label="Nama"
                placeholder="Nama"
                required
                x-model="selected.nama"
            />
            <x-input.text
                label="Nomor Induk Kependudukan (NIK)"
                placeholder="Nomor Induk Kependudukan (NIK)"
                required
                x-model="selected.nik"
            />
            <x-select
                label="Jenis Kelamin"
                placeholder="Pilih Jenis Kelamin"
                required
                x-model="selected.jenis_kelamin"
                :data="Options::gender()"
            />
            <x-input.text
                label="Tempat Lahir"
                placeholder="Tempat Lahir"
                required
                x-model="selected.tempat_lahir"
            />
            <x-input.date
                label="Tanggal Lahir"
                placeholder="Tanggal Lahir"
                required
                x-model="selected.tanggal_lahir"
            />
            <x-select
                label="Status Pernikahan"
                placeholder="Pilih Status Pernikahan"
                required
                x-model="selected.status_pernikahan"
                :data="Options::maritalStatus()"
            />
            <x-select
                label="Agama"
                placeholder="Pilih Agama"
                required
                x-model="selected.agama"
                :data="Options::religion()"
            />
            <x-select
                label="Pendapatan"
                placeholder="Pendapatan"
                required
                x-model="selected.pendapatan"
                :data="Options::monthlyIncome()"
            />
            <x-select
                label="Profesi"
                placeholder="Profesi"
                required
                x-model="selected.profesi"
                :data="Options::profession()"
            />
            <x-select
                label="Hidup"
                placeholder="Pilih Hidup"
                required
                x-model="selected.hidup"
                :data="[
                    [
                        'label' => 'Hidup',
                        'value' => 'true',
                    ],
                    [
                        'label' => 'Meninggal',
                        'value' => 'false',
                    ],
                ]"
            />
        </x-grid>

    </x-modal.form>

    <x-modal.form
        title="Edit Kekerabatan"
        titleClass="bg-info-100"
        :buttonClass="[
            'cancel' => 'hover:bg-info-200 text-info border border-info',
            'submit' => 'bg-info-100 hover:bg-info-200',
        ]"
        model="editModal"
        x-on:submit.prevent="() => {
            $wire.save(selected)
            close()
        }"
    >
        <x-grid class="w-full gap-3 md:grid-cols-2 md:gap-8">
            <x-select
                label="Kekerabatan"
                placeholder="Kekerabatan"
                required
                x-model="selected.kekerabatan"
                :data="Options::relatives()"
            />
            <x-input.text
                label="Nama"
                placeholder="Nama"
                required
                x-model="selected.nama"
            />
            <x-input.text
                label="Nomor Induk Kependudukan (NIK)"
                placeholder="Nomor Induk Kependudukan (NIK)"
                required
                x-model="selected.nik"
            />
            <x-select
                label="Jenis Kelamin"
                placeholder="Pilih Jenis Kelamin"
                required
                x-model="selected.jenis_kelamin"
                :data="Options::gender()"
            />
            <x-input.text
                label="Tempat Lahir"
                placeholder="Tempat Lahir"
                required
                x-model="selected.tempat_lahir"
            />
            <x-input.date
                label="Tanggal Lahir"
                placeholder="Tanggal Lahir"
                required
                x-model="selected.tanggal_lahir"
            />
            <x-select
                label="Status Pernikahan"
                placeholder="Pilih Status Pernikahan"
                required
                x-model="selected.status_pernikahan"
                :data="Options::maritalStatus()"
            />
            <x-select
                label="Agama"
                placeholder="Pilih Agama"
                required
                x-model="selected.agama"
                :data="Options::religion()"
            />
            <x-select
                label="Pendapatan"
                placeholder="Pendapatan"
                required
                x-model="selected.pendapatan"
                :data="Options::monthlyIncome()"
            />
            <x-select
                label="Profesi"
                placeholder="Profesi"
                required
                x-model="selected.profesi"
                :data="Options::profession()"
            />
            <x-select
                label="Hidup"
                placeholder="Pilih Hidup"
                required
                x-model="selected.hidup"
                :data="[
                    [
                        'label' => 'Hidup',
                        'value' => 'true',
                    ],
                    [
                        'label' => 'Meninggal',
                        'value' => 'false',
                    ],
                ]"
            />
        </x-grid>

    </x-modal.form>

    <x-modal.delete
        title="Hapus Kekerabatan"
        model="removeModal"
        x-on:submit.prevent="() => {
            $wire.remove(selected.id)
            close()
        }"
    />

</x-user.leader>
