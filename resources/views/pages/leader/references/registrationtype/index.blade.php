<x-user.leader x-data="{
    createModal: false,
    editModal: false,
    deleteModal: false,
    selected: {
        id: null,
        registration_type: null,
        name: null
    },
    data: {
        name: null,
        registration_type: null
    },
    toggleCreate() {
        this.createModal = !this.createModal;
    },
    toggleEdit(id, name, registration_type) {
        this.selected.id = id;
        this.selected.name = name;
        this.selected.registration_type = registration_type;
        this.editModal = !this.editModal;
    },
    toggleDelete(id) {
        this.selected.id = id;
        this.deleteModal = !this.deleteModal;
    }
}">
    <x-stack class="panel-root">
        <x-box-wrapper class="section-box">
            <x-group class="justify-between w-full md:gap-3">
                <x-text class="text-2xl font-bold text-primary md:text-3xl">
                    Jenis Pendaftaran
                </x-text>
                <x-button
                    class="gap-2 px-3 bg-transparent border rounded-lg border-primary text-primary hover:text-white-fix hover:bg-primary"
                    x-on:click="toggleCreate()"
                >
                    <span>Tambah Jenis Pendaftaran</span>
                    <i class="text-xl ph ph-plus"></i>
                </x-button>
            </x-group>
        </x-box-wrapper>

        <x-box-wrapper class="section-box">
            <livewire:tables.leader.references.registration-type-list :key="$table_test" />
        </x-box-wrapper>
    </x-stack>

    <x-modal.form
        title="Tambah Jenis Pendaftaran"
        model="createModal"
        x-on:submit.prevent="() => {
            $wire.save(data)
            close()
        }"
    >
        <x-stack class="w-full space-y-3">
            <x-input.text
                label="Nama Jenis Pendaftaran"
                placeholder="Nama Jenis Pendaftaran"
                required
                x-model='data.name'
            />
            <x-select
                label="Jalur Pendaftaran"
                placeholder="Jalur Pendaftaran"
                required
                :data="$optionRegistrationType"
                x-model='data.registration_type'
            />

        </x-stack>

    </x-modal.form>

    <x-modal.form
        title="Edit Jenis Pendaftaran"
        model="editModal"
        x-on:submit.prevent="() => {
            $wire.update(selected)
            close()
        }"
    >
        <x-stack class="w-full space-y-3">
            <x-input.text
                label="Nama Jenis Pendaftaran"
                placeholder="Nama Jenis Pendaftaran"
                required
                x-model="selected.name"
            />
            <x-select
                label="Jalur Pendaftaran"
                placeholder="Jalur Pendaftaran"
                :data="$optionRegistrationType"
                x-model="selected.registration_type"
                required
            />
        </x-stack>
    </x-modal.form>

    <x-modal.delete
        title="Hapus Jenis Pendaftaran"
        model="deleteModal"
        x-on:submit.prevent="() => {
            $wire.delete(selected.id)
            close()
        }"
    />
</x-user.leader>
