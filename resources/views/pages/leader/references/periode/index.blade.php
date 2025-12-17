<x-user.leader x-data="{
    createModal: false,
    editModal: false,
    deleteModal: false,
    selected: {
        id: null,
        registration_type: null
    },
    toggleCreate() {
        this.createModal = !this.createModal;
    },
    toggleEdit() {
        this.editModal = !this.editModal;
    },
    toggleDelete() {
        this.deleteModal = !this.deleteModal;
    }
}">
    <x-stack class="panel-root">
        <x-box-wrapper class="section-box">
            <x-group class="justify-between w-full md:gap-3">
                <x-text class="text-2xl font-bold text-primary md:text-3xl">
                    Periode
                </x-text>
                <x-button
                    class="gap-2 px-3 bg-transparent border rounded-lg border-primary text-primary hover:text-white-fix hover:bg-primary"
                    x-on:click="toggleCreate()"
                >
                    <span>Tambah Periode</span>
                    <i class="text-xl ph ph-plus"></i>
                </x-button>
            </x-group>
        </x-box-wrapper>

        <x-box-wrapper class="section-box">
            <livewire:tables.leader.references.periode-list />
        </x-box-wrapper>
    </x-stack>


    <x-modal.form
        title="Tambah Periode"
        model="createModal"
    >
        <x-stack class="w-full space-y-3">
            <x-input.text
                label="Nama Periode"
                placeholder="Nama Periode"
                required
            />
            <x-select
                label="Jenis Periode"
                placeholder="Jenis Periode"
                :data="$options"
                x-model="selected.registration_type"
                required
            />
            <template x-if="selected.registration_type === 'Mandiri'">
                <x-input.date
                    label="Batas Registrasi & Pembayaran Uang Pendaftaran"
                    placeholder="Batas Registrasi & Pembayaran Uang Pendaftaran"
                    required
                />
                <x-input.date
                    label="Batas Pengumuman Kelulusan"
                    placeholder="Batas Pengumuman Kelulusan"
                    required
                />
            </template>
            <x-input.date
                label="Batas Pembayaran UKT"
                placeholder="Batas Pembayaran UKT"
            />
            <x-select
                label="Status"
                placeholder="Status"
                required
            />
        </x-stack>
    </x-modal.form>

    <x-modal.form
        title="Edit Periode"
        model="editModal"
        x-model="selected.registration_type"
    >
        <x-stack class="w-full space-y-3">
            <x-input.text
                label="Nama Periode"
                placeholder="Nama Periode"
                required
            />
            <x-select
                label="Jenis Periode"
                placeholder="Jenis Periode"
                required
                x-model="selected.registration_type"
                :data="$options"
            />
            <template x-if="selected.registration_type === 'Mandiri'">
                <x-input.date
                    label="Batas Registrasi & Pembayaran Uang Pendaftaran"
                    placeholder="Batas Registrasi & Pembayaran Uang Pendaftaran"
                    required
                />
                <x-input.date
                    label="Batas Pengumuman Kelulusan"
                    placeholder="Batas Pengumuman Kelulusan"
                    required
                />
            </template>
            <x-input.date
                label="Batas Pembayaran UKT"
                placeholder="Batas Pembayaran UKT"
            />
            <x-select
                label="Status"
                placeholder="Status"
                required
            />
        </x-stack>
    </x-modal.form>

    <x-modal.delete
        title="Hapus Periode"
        model="deleteModal"
        x-on:submit=""
    />

</x-user.leader>
