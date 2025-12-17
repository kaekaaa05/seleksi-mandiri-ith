<x-user.admin x-data="{
    selected: {
        id: null,
        name: null,
        email: null,
        entry_way: null,
    },
    massCreateModal: false,
    massInputImageModal: false,
    removeModal: false,
    toggleMassCreate() {
        this.massCreateModal = !this.massCreateModal
    },
    toggleMassImageInput() {
        this.massInputImageModal = !this.massInputImageModal
    },
    toggleRemove(id) {
        this.selected.id = id
        this.removeModal = !this.removeModal
    },
    toCreate() {
        navigate('{{ route('admin.masterdata.camaba.add') }}')
    },
    toEdit(id) {
        navigate('{{ route('admin.masterdata.camaba.edit', '') }}' + '/' + id)
    }

}">
    <x-stack class="panel-root">

        <x-box-wrapper class="section-box">

            <x-group justify="between">
                <h1 class="text-2xl font-bold text-primary">
                    Camaba SNBP & SNBT
                </h1>
                <x-group class="gap-2" justify="between">
                    <p wire:loading>Proses sedang berlangsung...</p>
                    <x-button
                        class="px-3 space-x-4 bg-transparent border hover:bg-primary-100 text-primary border-primary hover:text-white md:rounded-lg"
                        x-on:click="toggleMassCreate()"
                    >
                        <span>Tambah Massal Camaba</span>
                        <i class="text-xl ph ph-user-plus"></i>
                    </x-button>
                    <x-button
                        class="px-3 space-x-4 bg-transparent border hover:bg-primary-100 text-primary border-primary hover:text-white md:rounded-lg"
                        x-on:click="toggleMassImageInput()"
                    >
                        <span>Tambah Massal Gambar</span>
                    </x-button>
                </x-group>
            </x-group>

        </x-box-wrapper>

        <x-box-wrapper class="space-y-3 section-box">

            <x-group
                class="w-full max-md:space-y-2 max-md:[&>*]:w-full min-h-12"
                justify="between"
            >
                <h1 class="text-2xl font-bold text-primary">
                    Daftar Camaba SNBP & SNBT
                </h1>
                <x-button
                    class="px-3 space-x-3 bg-transparent border rounded-lg hover:bg-primary-100 text-primary border-primary hover:text-white-fix"
                    x-on:click="navigate('{{ route('admin.masterdata.camaba.add') }}')"
                >
                    <span>Tambah User</span>
                    <i class="text-lg ph-bold ph-plus "></i>
                </x-button>
            </x-group>

            <livewire:tables.admin.masterdata.camaba :key="$table_camaba" />

        </x-box-wrapper>

    </x-stack>

    <x-modal.form
        title="Tambah Massal Camaba"
        model="massCreateModal"
        novalidate
        enctype="multipart/form-data"
        x-on:submit.prevent="() => {
            $wire.save()
            close()
        }"
    >
        <x-stack class="w-full gap-4">
            <x-grid class="gap-5 md:grid-cols-2">
                {{-- <x-stack class="w-full gap-4">
                    <p>
                        Untuk menambahkam Data secara massal, silahkan unduh template file .csv
                        berikut.
                    </p>
                    <a
                        class="font-bold text-primary"
                        href="#"
                    >
                        Unduh Template
                    </a>
                    <p>
                        Silahkan isi template file .csv berdasarkan field yang diberikan. Kemudian
                        unggah pada form di sebelah.
                    </p>
                </x-stack> --}}

                {{-- <x-input.dropzone 
                    pointer
                    wire:model="fileCamaba"
                >
                    <x-slot name="placeholder">
                        <x-stack
                            class="items-center justify-center w-full h-full gap-3 py-6 group-hover:text-accent"
                        >
                            <i class="text-5xl ph ph-file-plus"></i>
                            <x-text class="text-center">
                                Klik atau seret dokumen ke sini untuk
                                mengunggah.
                            </x-text>
                        </x-stack>
                    </x-slot>
                </x-input.dropzone> --}}
            </x-grid>

            <p>
                Silahkan masukkan tipe jalur registrasi, data camaba dan data prodi pilihan camaba
            </p>

            <x-select
                label="Jalur Masuk"
                placeholder="Pilih Jalur Masuk"
                :data="$jalur_masuk"
                wire:model="bulkRegistrationType"
            />

            <x-input.file
                label="Data Camaba"
                wire:model="camabaDataFile"
            />

            <x-stack class="w-full gap-4">
                <p>
                    Untuk menambahkan Data secara massal, silahkan unduh template file .csv
                    berikut.
                </p>
                <a
                    class="font-bold text-primary"
                    href="{{ asset('docs/template_snbp.xls') }}"
                >
                    Unduh Template SNBP
                </a>
                <a
                    class="font-bold text-primary"
                    href="{{ asset('docs/template_snbt.xls') }}"
                >
                    Unduh Template SNBT
                </a>
                <p>
                    Silahkan isi template file .csv berdasarkan field yang diberikan. Kemudian
                    unggah pada form di atas.
                </p>
            </x-stack>

            <p wire:loading>Proses sedang berlangsung...</p>
        </x-stack>

    </x-modal.form>

    <x-modal.delete
        model="removeModal"
        title="Hapus User?"
        x-on:submit.prevent="() => {
            $wire.delete(selected.id); 
            close()
        }"
    />

    <x-modal.form
        title="Tambah Massal Gambar Camaba"
        model="massInputImageModal"
        novalidate
        enctype="multipart/form-data"
        x-on:submit.prevent="() => {
            $wire.saveImageMass()
            close()
        }"
    >
        <x-stack class="w-full gap-4">

            <p>
                Silahkan pilih foto (.zip) secara massal
            </p>

            <x-input.file
                label="Pilih Gambar"
                wire:model="zip_file"
                accept=".zip"
            />

            <p wire:loading>Proses sedang berlangsung...</p>
        </x-stack>

    </x-modal.form>


</x-user.admin>
