<x-user.leader x-data="{
    categoryCreateModal: false,
    categoryEditModal: false,
    categoryDeleteModal: false,

    subCategoryCreateModal: false,
    subCategoryEditModal: false,
    subCategoryDeleteModal: false,

    selectedCategory: {
        id: null,
        title: null,
    },

    selectedSubCategory: {
        id: null,
        title: null,
        categoryId: null,
    },

    data: {
        name: null,
    },

    categoryCreate() {
        this.categoryCreateModal = true;
    },
    categoryEdit(id, title) {
        this.selectedCategory.id = id;
        this.selectedCategory.title = title;
        this.categoryEditModal = true;
    },
    categoryDelete(id) {
        this.selectedCategory.id = id;
        this.categoryDeleteModal = true;
    },

    subCategoryCreate() {
        this.subCategoryCreateModal = true;
    },
    subCategoryShow(id) {
        navigate('{{ route('leader.references.guest.faq.edit', '') }}' + '/' + id);
    },
    subCategoryEdit(id, title, categoryId) {
        this.selectedSubCategory.id = id;
        this.selectedSubCategory.title = title;
        this.selectedSubCategory.categoryId = categoryId;
        this.subCategoryEditModal = true;
    },
    subCategoryDelete(id) {
        this.selectedSubCategory.id = id;
        this.subCategoryDeleteModal = true;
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
                Kelola FAQ
            </span>
        </x-group>
    </x-slot>

    <x-stack class="panel-root">
        <x-box-wrapper class="section-box">
            <x-group class="gap-3">
                <x-button
                    class="gap-2 px-2 bg-transparent rounded-lg text-primary hover:text-white-fix hover:bg-primary"
                    x-on:click="navigate('{{ route('leader.references.guest') }}')"
                >
                    <i class="text-2xl ph ph-arrow-left md:text-3xl"></i>
                </x-button>
                <x-text class="text-2xl font-bold text-primary md:text-3xl">
                    Kelola FAQ
                </x-text>
            </x-group>
        </x-box-wrapper>

        <x-box-wrapper class="section-box">
            <x-stack class="space-y-3">
                <x-group class="justify-between w-full">
                    <x-text class="text-lg font-bold text-primary md:text-2xl">
                        Kategori
                    </x-text>

                    <x-button
                        class="button-outline"
                        x-on:click="categoryCreate()"
                    >
                        <span>Tambah Kategori</span>
                        <i class="text-xl ph ph-plus"></i>
                    </x-button>
                </x-group>

                <livewire:tables.leader.references.guest.category-list :key="$table_test" />
            </x-stack>
        </x-box-wrapper>

        <x-box-wrapper class="section-box">
            <x-stack class="space-y-3">
                <x-group class="justify-between w-full">
                    <x-text class="text-lg font-bold text-primary md:text-2xl">
                        Subkategori
                    </x-text>

                    <x-button
                        class="button-outline"
                        x-on:click="subCategoryCreate()"
                    >
                        <span>Tambah Subkategori</span>
                        <i class="text-xl ph ph-plus"></i>
                    </x-button>
                </x-group>

                <livewire:tables.leader.references.guest.sub-category-list :key="$table_test" />
            </x-stack>
        </x-box-wrapper>
    </x-stack>

    {{-- Kategori --}}
    <x-modal.form
        title="Tambah Kategori"
        model="categoryCreateModal"
        x-on:submit.prevent="() => {
            $wire.createCategory(data);
            close();
        }"
    >
        <x-input.text
            label="Nama Kategori"
            placeholder="Nama Kategori"
            required
            x-model="data.name"
        />
    </x-modal.form>

    <x-modal.form
        title="Edit Kategori"
        model="categoryEditModal"
        titleClass="bg-info-100"
        x-on:submit.prevent="() => {
            $wire.updateCategory(selectedCategory);
            close();
        }"
    >
        <x-input.text
            label="Nama Kategori"
            placeholder="Nama Kategori"
            required
            x-model="selectedCategory.title"
        />
    </x-modal.form>

    <x-modal.delete
        title="Hapus Kategori"
        model="categoryDeleteModal"
        x-on:submit.prevent="() => {
            $wire.deleteCategory(selectedCategory.id);
            close();
        }"
    />

    {{-- Subkategori --}}
    <x-modal.form
        title="Tambah Sub Kategori"
        model="subCategoryCreateModal"
        x-on:submit.prevent="() => {
            $wire.createSubCategory(data);
            close();
        }"
    >
        <x-input.text
            label="Nama Sub Kategori"
            placeholder="Nama Sub Kategori"
            required
            x-model="data.name"
        />

        <x-select
            label="Kategori Umum"
            placeholder="Pilih Kategori Umum"
            required
            :data="$options"
            x-model="data.category_id"
        />
    </x-modal.form>

    <x-modal.form
        title="Edit Sub Kategori"
        model="subCategoryEditModal"
        titleClass="bg-info-100"
        x-on:submit.prevent="() => {
            $wire.updateSubCategory(selectedSubCategory);
            close();
        }"
    >
        <x-input.text
            label="Nama Sub Kategori"
            placeholder="Nama Sub Kategori"
            x-model="selectedSubCategory.title"
            required
        />

        <x-select
            label="Kategori Umum"
            placeholder="Pilih Kategori Umum"
            x-model="selectedSubCategory.categoryId"
            :data="$options"
            required
        />
    </x-modal.form>

    <x-modal.delete
        title="Hapus Sub Kategori"
        model="subCategoryDeleteModal"
        x-on:submit.prevent="() => {
            $wire.deleteSubCategory(selectedSubCategory.id);
            close();
        }"
    />

</x-user.leader>
