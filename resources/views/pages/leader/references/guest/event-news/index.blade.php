<x-user.leader x-data="{
    selected: {
        id: null,
        title: null,
    },
    deleteModal: false,
    toggleCreate() {
        navigate('{{ route('leader.references.guest.event-and-news.add') }}');
    },
    toggleDelete(id) {
        this.selected.id = id;
        this.deleteModal = true;
    },
    toggleShow(id) {
        navigate('{{ route('leader.references.guest.event-and-news.edit', '') }}' + '/' + id);
    },
}">
    <x-slot name="header">
        <x-group class="space-x-2 [&>*]:select-none">
            <a
                class="hover:text-primary"
                href="{{ route('leader.references.guest') }}"
                wire:navigate
            >
                Referensi Guest
            </a>
            <span>
                /
            </span>
            <span class="font-bold text-accent">
                Kelola Event & Berita
            </span>
        </x-group>
    </x-slot>

    <x-stack class="panel-root">
        <x-box-wrapper class="section-box">
            <x-group class="justify-between w-full md:gap-3">
                <x-group class="gap-3">
                    <x-button
                        class="gap-2 px-2 bg-transparent rounded-lg text-primary hover:text-white-fix hover:bg-primary"
                        x-on:click="navigate('{{ route('leader.references.guest') }}')"
                    >
                        <i class="text-2xl ph ph-arrow-left md:text-3xl"></i>
                    </x-button>
                    <x-text class="text-2xl font-bold text-primary md:text-3xl">
                        Kelola Event & Berita
                    </x-text>
                </x-group>

                <x-button
                    class="gap-3 px-3 bg-transparent border rounded-lg border-primary text-primary hover:bg-primary hover:text-white-fix"
                    x-on:click="toggleCreate()"
                >
                    <span class="hidden md:inline">
                        Tambah Konten
                    </span>
                    <i class="text-2xl ph ph-plus"></i>
                </x-button>
            </x-group>
        </x-box-wrapper>

        <x-box-wrapper class="section-box">
            <livewire:tables.leader.references.guest.news-event-list />
        </x-box-wrapper>
    </x-stack>

    <x-modal.delete
        title="Hapus Konten"
        model="deleteModal"
        x-on:submit.prevent="() => {
            $wire.delete(selected.id);
            deleteModal = false;
        }"
    />
</x-user.leader>
