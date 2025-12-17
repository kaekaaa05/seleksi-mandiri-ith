<x-user.leader x-data="{
    createModal: false,
    editModal: false,
    deleteModal: false,
    selected: {
        id: null,
        description: null
    },
    toggleCreate() {
        this.createModal = !this.createModal;
    },
    toggleEdit(id, description) {
        this.selected.id = id;
        this.selected.description = description;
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
                href="{{ route('leader.references.majors') }}"
                wire:navigate
            >
                Program Studi
            </a>
            <span>
                /
            </span>
            <span class="font-bold text-accent">
                Tambah Konten
            </span>
        </x-group>
    </x-slot>

    <x-stack class="panel-root">
        <x-box-wrapper class="section-box">
            <x-group class="justify-between w-full md:gap-3">
                <x-group class="gap-4">
                    <x-button
                        class="gap-2 px-2 bg-transparent rounded-lg text-primary hover:text-white-fix hover:bg-primary"
                        x-on:click="navigate('{{ route('leader.references.majors') }}')"
                    >
                        <i class="text-2xl ph ph-arrow-left md:text-3xl"></i>
                    </x-button>
                    <x-text class="text-2xl font-bold text-primary md:text-3xl">
                        {{ $header }} Program Studi
                    </x-text>
                </x-group>
                <x-button
                    class="gap-2 px-4 bg-transparent border max-sm:w-full text-success border-success hover:bg-success hover:text-white-fix"
                >
                    <i class="ph ph-check"></i>
                    <span>Simpan</span>
                </x-button>
            </x-group>
        </x-box-wrapper>

        <x-box-wrapper class="section-box">
            <x-input.dropzone />
        </x-box-wrapper>

        <x-box-wrapper class="section-box">
            <x-stack class="w-full space-y-4 md:space-y-6">
                <x-input.text
                    label="Kode Program Studi"
                    placeholder="Kode program studi"
                    required
                />
                <x-input.text
                    label="Nama Program Studi"
                    placeholder="Nama program studi"
                    required
                />
                <x-select
                    label="Jalur"
                    placeholder="Pilih jalur"
                    required
                />
                <x-input.textarea
                    label="Deskripsi"
                    placeholder="Deskripsi program studi"
                    required
                />

                <x-stack class="w-full">
                    <x-group class="font-bold text-black/60">
                        <x-text>Profil Lulusan</x-text>
                        <span class="text-danger">*</span>
                    </x-group>

                    {{-- Konten Profil --}}
                    <x-group
                        class="w-full md:gap-3"
                        x-data="{
                            index: 1,
                            id: 1,
                            description: 'Data Scientist/Analyst: Menganalisis data besar (big data) menggunakan metode matematika untuk mendapatkan informasi dan pengetahuan melalui model prediktif, identifikasi pola, dan analisisdata.'
                        }"
                    >
                        <x-text
                            class="mb-auto"
                            x-text="index + '.'"
                        />
                        <x-text
                            class="flex-1"
                            x-text="description"
                        />
                        <x-group class="gap-3 mb-auto">
                            <x-table.edit x-on:click="toggleEdit(id, description)" />
                            <x-table.delete x-on:click="toggleDelete(id)" />
                        </x-group>
                    </x-group>
                    {{-- End of Konten Profil --}}

                    <x-button
                        class="w-full h-10 my-4 bg-surface-200 text-black/60 hover:bg-black-fix/60 hover:text-white-fix"
                        x-on:click="toggleCreate()"
                    >
                        <i class="text-2xl ph ph-plus"></i></i>
                    </x-button>
                </x-stack>

            </x-stack>
        </x-box-wrapper>
    </x-stack>

    <x-modal.form
        title="Tambah Profil Lulusan"
        model="createModal"
    >
        <x-input.textarea
            label="Deskripsi"
            placeholder="Deskripsi program studi"
            required
        />
    </x-modal.form>

    <x-modal.form
        title="Edit Profil Lulusan"
        model="editModal"
    >
        <x-input.textarea
            label="Deskripsi"
            placeholder="Deskripsi program studi"
            x-model="selected.description"
            required
        />
    </x-modal.form>

    <x-modal.delete
        title="Hapus Profil Lulusan"
        model="deleteModal"
    />

</x-user.admin>
