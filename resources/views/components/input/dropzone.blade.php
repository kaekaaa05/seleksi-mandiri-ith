@php
    $fileInputRef = Reference::generate('DropzoneRef');
    $pointer = $attributes->has('pointer') ? $attributes->get('pointer', 'false') : false;
@endphp


<x-stack
    class="w-full border border-dashed border-base-300 rounded-lg relative group "
    x-data="{
        files: null,
        dragover: false,
    }"
    x-bind:class="{
        'border-2 border-primary-100': dragover,
    }"
>

    <input
        {{ $attributes->except(['class', 'id']) }}
        type="file"
        class="absolute inset-0 w-full h-full z-[1] m-0 p-0 outline-none opacity-0 {{ $pointer ? 'cursor-pointer' : '' }}"
        id="{{ $fileInputRef }}"
        x-on:change="files = Object.values($event.target.files)"
        x-on:dragover="dragover = true"
        x-on:dragleave="dragover = false"
        x-on:drop="dragover = false"
        x-bind:title="files ? files[0].name : undefined"
    >

    <template x-if="!files">
        @isset($placeholder)
            {{ $placeholder }}
        @else
            <x-stack class="w-full items-center p-5 md:p-8">
                <x-text
                    class="font-semibold text-2xl"
                    x-bind:class="{
                        'text-black': !dragover
                    }"
                >
                    Seret File Ke Sini
                </x-text>
                <x-text x-bind:class="{ 'text-base-300': !dragover }">
                    atau tekan untuk mengunggah
                </x-text>
                <x-button
                    class="gap-x-2 mt-6 group-hover:bg-primary-200 group-hover:text-accent-100 z-[2]"
                    x-on:click="document.getElementById('{{ $fileInputRef }}').click()"
                >
                    <span>Unggah File</span>
                    <i class="ph ph-upload-simple text-xl"></i>
                </x-button>
            </x-stack>
        @endisset
    </template>

    <template x-if="files && files.length > 0">
        <x-stack class="relative w-full h-full p-5">
            <x-button
                class="absolute top-0 left-0 m-3 bg-danger-100 text-white-fix z-[5] hover:bg-danger-200 px-3 gap-2"
                x-on:click="files = null"
            >
                <span>Hapus</span>
                <i class="ph ph-trash text-xl"></i>
            </x-button>

            <template x-if="files[0].type.includes('image/')">
                <x-image
                    class="w-full h-full max-h-64 object-contain"
                    x-bind:src="URL.createObjectURL(files[0])"
                />
            </template>

            <template x-if="!files[0].type.includes('image/')">
                <x-stack class="w-full gap-3 items-center py-4 md:py-8 mx-auto">
                    <i class="ph ph-file text-accent text-2xl md:text-4xl"></i>
                    <x-text
                        class="text-primary"
                        x-text="files[0].name"
                    />
                </x-stack>
            </template>
        </x-stack>
    </template>

</x-stack>
