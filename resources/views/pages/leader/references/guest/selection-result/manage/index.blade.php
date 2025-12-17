<x-user.leader x-data="{
    title: '{{ $title }}',
    data: {
        id: '{{ $data['id'] ?? '' }}',
        title: '{{ $data['title'] ?? '' }}',
        content: '{{ $data['description'] ?? '' }}'
    },
    image: null,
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
                href="{{ route('leader.references.guest.selection-result') }}"
                wire:navigate
            >
                Kelola Hasil Seleksi
            </a>
            <span>
                /
            </span>
            <span class="font-bold text-accent">
                {{ $title }}
            </span>
        </x-group>
    </x-slot>
    <x-stack class="panel-root">

        <x-box-wrapper class="section-box">
            <x-group class="justify-between w-full md:gap-3">
                <x-group class="gap-3">
                    <x-button
                        class="gap-2 px-2 bg-transparent rounded-lg text-primary hover:text-white-fix hover:bg-primary"
                        x-on:click="navigate('{{ route('leader.references.guest.selection-result') }}')"
                    >
                        <i class="text-2xl ph ph-arrow-left md:text-3xl"></i>
                    </x-button>
                    <x-text class="text-2xl font-bold text-primary md:text-3xl">
                        {{ $title }}
                    </x-text>
                </x-group>
                <x-button
                    class="gap-2 px-4 bg-transparent border max-sm:w-full text-success border-success hover:bg-success hover:text-white-fix"
                    x-on:click="$wire.save(data)"
                >
                    <i class="ph ph-check"></i>
                    <span>Simpan</span>
                </x-button>
            </x-group>
        </x-box-wrapper>

        <x-box-wrapper class="section-box">
            <x-input.dropzone wire:model='image' />
        </x-box-wrapper>

        <x-box-wrapper
            class="section-box"
            x-data="{
                content: '',
            }"
        >
            <x-stack class="w-full space-y-6">
                <x-input.text
                    label="Judul"
                    placeholder="Judul"
                    required
                    x-model="data.title"
                />

                <x-divider class="border-black/10" />

                <x-text-editor
                    label="Deskripsi"
                    model="data.content"
                >
                    {!! $data['description'] ?? '' !!}

                </x-text-editor>
            </x-stack>

        </x-box-wrapper>

    </x-stack>

</x-user.leader>
