<x-user.leader x-data="{
    createModal: false,
    editModal: false,
    deleteModal: false,
    selected: {
        id: null,
        name: null
    },
    toggleCreate() {
        this.createModal = !this.createModal;
    },
    edit(id, name) {
        this.selected.id = text(id);
        this.selected.name = text(name);
        this.editModal = true;
    },
    remove(id) {
        this.selected.id = text(id);
        this.deleteModal = true;
    },
}">
    <x-stack class="panel-root">
        <x-box-wrapper class="section-box">
            <x-group class="w-full justify-between md:gap-3">
                <x-text class="text-primary font-bold text-2xl md:text-3xl">
                    Tanda Pengenal
                </x-text>
                <x-button
                    class="bg-transparent border border-primary text-primary hover:text-white-fix hover:bg-primary rounded-lg px-3 gap-2"
                    x-on:click="toggleCreate()"
                >
                    <span>Tambah Tanda Pengenal</span>
                    <i class="ph ph-plus text-xl"></i>
                </x-button>
            </x-group>
        </x-box-wrapper>

        <x-box-wrapper class="section-box">
            <livewire:tables.leader.references.badge-list :key="$table_test" />
        </x-box-wrapper>
    </x-stack>

    <x-modal.form
        title="Tambah Tanda Pengenal"
        model="createModal"
        x-data="{
            name: null
        }"
        x-on:submit.prevent="() => {
            $wire.createBadge(name)
            close()
        }"
    >
        <x-stack class="w-full space-y-3">
            <x-input.text
                label="Nama Tanda Pengenal"
                placeholder="Nama Tanda Pengenal"
                required
                x-model="name"
            />
        </x-stack>

    </x-modal.form>

    <x-modal.form
        title="Edit Tanda Pengenal"
        model="editModal"
        x-data="{
            name: selected.name
        }"
        x-on:submit.prevent="() => {
            $wire.updateBadge(selected.id, name)
            close()
        }"
    >
        <x-stack class="w-full space-y-3">
            <x-input.text
                label="Nama Tanda Pengenal"
                placeholder="Nama Tanda Pengenal"
                required
                x-model="name"
            />
        </x-stack>
    </x-modal.form>

    <x-modal.delete
        title="Hapus Tanda Pengenal"
        model="deleteModal"
        x-on:submit.prevent="() => {
            $wire.removeBadge(selected.id)
            close()
        }"
    />
</x-user.leader>
