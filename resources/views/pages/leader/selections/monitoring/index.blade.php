<x-user.leader x-data="{
    selected: {
        id: null,
        status_pembayaran: null,
        nomor_ujian: null,
        nama_lengkap: null,
        nik: null,
        email: null,
        nomor_telepon: null,
    },
    editModal: false,
    deleteModal: false,

    edit(id, status_pembayaran, nomor_ujian, nama_lengkap, nik, email, nomor_telepon) {
        this.selected.id = id;
        this.selected.status_pembayaran = status_pembayaran;
        this.selected.nomor_ujian = nomor_ujian;
        this.selected.nama_lengkap = nama_lengkap;
        this.selected.nik = nik;
        this.selected.email = email;
        this.selected.nomor_telepon = nomor_telepon;
        this.editModal = true;
    },

    remove(id) {
        this.selected.id = id;
        this.deleteModal = true;
    }


}">
    <x-stack class="panel-root">

        <x-box-wrapper class="section-box">
            <h1 class="font-bold text-3xl text-primary">
                Monitoring Peserta
            </h1>
        </x-box-wrapper>

        <x-box-wrapper class="section-box">

            <x-stack class="w-full space-y-3">
                <x-group class="w-full max-md:space-y-2 max-md:[&>*]:w-full min-h-12">
                    <h1 class="font-bold text-2xl text-primary">
                        Peserta Ujian
                    </h1>
                </x-group>

                <livewire:tables.leader.selections.monitoring :key="$table_peserta_ujian" />

            </x-stack>
        </x-box-wrapper>

    </x-stack>


    {{-- Modal Edit User --}}
    <x-modal.form
        title="Edit Peserta"
        submitLabel="Edit"
        model="editModal"
        x-data="{
            status_pembayaran: selected.status_pembayaran,
            nomor_ujian: selected.nomor_ujian,
            nama_lengkap: selected.nama_lengkap,
            nik: selected.nik,
            email: selected.email,
            nomor_telepon: selected.nomor_telepon,
        }"
    >
        <x-grid class="w-full md:grid-cols-2 gap-3">
            <x-select
                label="Status Uang Ujian"
                placeholder="Pilih Status Uang Ujian"
                required
                x-model="status_pembayaran"
            />
            <x-input.text
                label="Nomor Ujian"
                required
                x-model="nomor_ujian"
            />
            <x-input.text
                label="Nama Lengkap"
                placeholder="Nama Lengkap Peserta"
                required
                x-model="nama_lengkap"
            />
            <x-input.text
                label="Nomor Induk Kependudukan (NIK)"
                placeholder="Nomor Induk Kependudukan (NIK)"
                required
                x-model="nik"
            />
            <x-input.text
                label="Email"
                placeholder="Email Peserta"
                required
                x-model="email"
            />
            <x-input.text
                label="Nomor Telepon"
                placeholder="Nomor Telepon Peserta"
                required
                x-model="nomor_telepon"
            />

        </x-grid>

    </x-modal.form>

    {{-- Modal Hapus User --}}
    <x-modal.delete
        model="deleteModal"
        title="Hapus User?"
        action="#"
    />

</x-user.leader>
