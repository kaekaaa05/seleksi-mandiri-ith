<x-user.leader x-data="{
    createModal: false,
    editModal: false,
    deleteModal: false,

    selected: {
        id: null,
        title: null,
        content: null,
    },

    toggleCreate() {
        this.createModal = true;
    },
    toggleEdit(id, title, content) {
        this.selected.id = id;
        this.selected.title = title;
        this.selected.content = content;
        this.editModal = true;
    },
    toggleDelete(id) {
        this.selected.id = id;
        this.deleteModal = true;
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
            <a
                class="hover:text-primary"
                href="{{ route('leader.references.guest.faq') }}"
                wire:navigate
            >
                Kelola FAQ
            </a>
            <span>
                /
            </span>
            <span class="font-bold text-accent">
                Persyaratan Dokumen Tambahan
            </span>
        </x-group>
    </x-slot>
    <x-stack class="panel-root">
        <x-box-wrapper class="section-box">
            <x-group class="gap-3">
                <x-button
                    class="gap-2 px-2 bg-transparent rounded-lg text-primary hover:text-white-fix hover:bg-primary"
                    x-on:click="navigate('{{ route('leader.references.guest.faq') }}')"
                >
                    <i class="text-2xl ph ph-arrow-left md:text-3xl"></i>
                </x-button>
                <x-text class="text-2xl font-bold text-primary md:text-3xl">
                    Persyaratan Dokumen Tambahan
                </x-text>
            </x-group>
        </x-box-wrapper>

        @foreach ($faqs as $faq)
            <x-accordion
                label="{{ $faq['label'] }}"
                :action="$faq['action']"
            >
                {{ str_replace('\n', "\n", $faq['content']) }}
            </x-accordion>
        @endforeach

        <x-button
            class="w-full button-outline"
            x-on:click="toggleCreate()"
        >
            <span>Tambah Pertanyaan</span>
            <i class="text-xl ph ph-plus"></i>
        </x-button>
    </x-stack>

    <x-modal.form
        model="createModal"
        title="Tambah Pertanyaan"
        x-on:submit.prevent="() => {
            $wire.create(selected);
            close()
        }"
    >
        <x-input.text
            label="Pertanyaan"
            placeholder="Pertanyaan"
            required
            x-model="selected.title"
        />

        <x-input.textarea
            label="Jawaban"
            placeholder="Jawaban"
            required
            x-model="selected.content"
        />
    </x-modal.form>

    <x-modal.form
        model="editModal"
        title="Ubah Pertanyaan"
        titleClass="bg-info-100"
        x-on:submit.prevent="() => {
            $wire.update(selected);
            close()
        }"
    >
        <x-input.text
            label="Pertanyaan"
            placeholder="Pertanyaan"
            required
            x-model="selected.title"
        />

        <x-input.textarea
            label="Jawaban"
            placeholder="Jawaban"
            required
            x-model="selected.content"
        />
    </x-modal.form>

    <x-modal.delete
        title="Hapus Pertanyaan"
        model="deleteModal"
        x-on:submit.prevent="() => {
            $wire.delete(selected.id);
            close()
        }"
    />

</x-user.leader>
