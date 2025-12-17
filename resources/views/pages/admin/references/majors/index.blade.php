<x-user.admin x-data="{
    createModal: false,
    editModal: false,
    deleteModal: false,
    selected: {
        id: null,
        registration_type: null
    },
    toEdit(id) {
        navigate('{{ route('admin.references.majors.edit', '') }}' + '/' + id)
    },
    toggleDelete(id) {
        this.selected.id = text(id);
        this.deleteModal = !this.deleteModal;
    }
}">
    <x-stack class="panel-root">
        <x-box-wrapper class="section-box">
            <x-group class="justify-between w-full md:gap-3">
                <x-text class="text-2xl font-bold text-primary md:text-3xl">
                    Program Studi
                </x-text>
                <x-button
                    class="gap-2 px-3 bg-transparent border rounded-lg border-primary text-primary hover:text-white-fix hover:bg-primary"
                    x-on:click="$wire.navigate('admin.references.majors.add')"
                >
                    <span>Tambah Program Studi</span>
                    <i class="text-xl ph ph-plus"></i>
                </x-button>
            </x-group>
        </x-box-wrapper>

        <x-box-wrapper class="section-box">
            <livewire:tables.admin.references.major-list :key="$table_test" />
        </x-box-wrapper>
    </x-stack>

    <x-modal.delete
        title="Hapus Nominal Pembayaran"
        model="deleteModal"
        x-on:submit.prevent="() => {
            $wire.removeStudyProgram(selected.id)
            close()
        }"
    />

</x-user.admin>
