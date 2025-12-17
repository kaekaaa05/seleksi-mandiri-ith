<x-user.leader x-data="{
    createModal: false,
    editModal: false,
    deleteModal: false,
    selected: {
        id: null,
        registration_type: null
    },
    toggleCreate() {
        $wire.navigate('{{ route('leader.references.majors.add') }}');
    },
    toggleShow() {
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
                    Program Studi
                </x-text>
                <x-button
                    class="gap-2 px-3 bg-transparent border rounded-lg border-primary text-primary hover:text-white-fix hover:bg-primary"
                    x-on:click="toggleCreate()"
                >
                    <span>Tambah Program Studi</span>
                    <i class="text-xl ph ph-plus"></i>
                </x-button>
            </x-group>
        </x-box-wrapper>

        <x-box-wrapper class="section-box">
            <livewire:tables.leader.references.major-list />
        </x-box-wrapper>
    </x-stack>

</x-user.leader>
