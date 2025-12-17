<x-user.admin x-data="{
    createModal: false,
    editModal: false,
    deleteModal: false,
    selected: {
        id: null,
    },
    data: {
        image: null,
    },
    toggleCreate() {
        this.createModal = !this.createModal;
    },
    toggleEdit(id) {
        this.selected.id = id;
        this.editModal = !this.editModal;
    },
    toggleDelete(id) {
        this.selected.id = id;
        this.deleteModal = !this.deleteModal;
    },
}">
    <x-slot name="header">
        <x-group class="space-x-2 [&>*]:select-none">
            <a
                class="hover:text-primary"
                href="{{ route('admin.references.guest') }}"
                wire:navigate
            >
                Referensi Guest
            </a>
            <span>
                /
            </span>
            <span class="font-bold text-accent">
                Kelola Galeri
            </span>
        </x-group>
    </x-slot>

    <x-stack class="panel-root">
        <x-box-wrapper class="section-box">
            <x-group class="justify-between w-full md:gap-3">
                <x-group class="gap-3">
                    <x-button
                        class="gap-2 px-2 bg-transparent rounded-lg text-primary hover:text-white-fix hover:bg-primary"
                        x-on:click="navigate('{{ route('admin.references.guest') }}')"
                    >
                        <i class="text-2xl ph ph-arrow-left md:text-3xl"></i>
                    </x-button>
                    <x-text class="text-2xl font-bold text-primary md:text-3xl">
                        Kelola Galeri
                    </x-text>
                </x-group>

                <x-button
                    class="gap-3 px-3 bg-transparent border rounded-lg border-primary text-primary hover:bg-primary hover:text-white-fix"
                    x-on:click="toggleCreate()"
                >
                    <span class="hidden md:inline">
                        Tambah Gambar
                    </span>
                    <i class="text-2xl ph ph-plus"></i>
                </x-button>
            </x-group>
        </x-box-wrapper>

        <x-box-wrapper class="space-y-8 section-box">
            @if($mainPhoto)
            <x-box class="relative w-full rounded-lg">
                <x-image
                    class="object-cover w-full rounded-lg max-h-96"
                    src="{{ Reference::storage($mainPhoto->image) }}"
                />
                <x-overlay>
                    <x-stack class="items-end w-full h-full p-3 justiy-end">
                        <x-group class="mt-auto">
                            <x-button
                                class="px-3 bg-danger-100 text-white-fix hover:bg-danger-200"
                                x-on:click="$wire.delete('{{ $mainPhoto->id }}')"
                            >
                                <i class="text-xl ph ph-trash"></i>
                            </x-button>
                        </x-group>
                    </x-stack>
                </x-overlay>
            </x-box>
            @endif
            <x-divider class="border-black/20" />
            <x-grid class="gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($photos as $photo)
                    <x-box class="relative w-full rounded-lg">
                        <x-image
                            class="object-cover w-full h-full rounded-lg max-h-96"
                            src="{{ Reference::storage($photo->image) }}"
                        />
                        <x-overlay>
                            <x-stack class="items-end w-full h-full p-3 justiy-end">
                                <x-group class="gap-3 mt-auto">
                                    <x-button
                                        class="gap-3 px-3"
                                    x-on:click="$wire.setMainPhoto('{{ $photo->id }}')"
                                    >
                                        <i class="text-xl ph ph-caret-up"></i>
                                        <span class="max-lg:hidden">Jadikan Gambar Utama</span>
                                    </x-button>
                                    <x-button
                                        class="px-3 bg-danger-100 text-white-fix hover:bg-danger-200"
                                        x-on:click="$wire.delete('{{ $photo->id }}')"
                                    >
                                        <i class="text-xl ph ph-trash"></i>
                                    </x-button>
                                </x-group>
                            </x-stack>
                        </x-overlay>
                    </x-box>
                @endforeach
            </x-grid>
        </x-box-wrapper>
    </x-stack>

    <x-modal.form
        title="Tambah Gambar"
        model="createModal"
        x-on:submit.prevent="() => {
            $wire.save()
            close()
        }"
    >
        <x-input.dropzone wire:model="image" />
    </x-modal.form>

    <x-modal.form
        title="Ubah Gambar"
        model="editModal"
    >
        <x-input.dropzone />
    </x-modal.form>

    <x-modal.delete
        title="Hapus Gambar"
        model="deleteModal"
    />
</x-user.admin>
