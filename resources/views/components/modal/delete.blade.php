@props([
    'title' => 'Hapus Data?',
    'description' => 'Data yang dihapus tidak dapat dipulihkan kembali.',
    'submitButtonModel' => null,
    'model',
])

<x-base-modal
    model="{{ $model }}"
    title="{{ $title }}"
    size="lg"
    titleClass="bg-danger-100"
    boxClass="w-full max-sm:h-fit h-full"
    innerClass="max-sm:h-fit max-sm:min-h-fit"
>
    <x-group class="w-full px-8 items-start space-x-4 md:space-x-8 py-4">
        <div class="flex h-20 w-20 rounded-full bg-danger-100 text-center justify-center">
            <i class="ph ph-trash text-white-fix text-5xl my-auto"></i>
        </div>

        <x-stack class="flex-1">
            <span class="font-bold text-2xl">
                {{ $title }}
            </span>
            <p class="max-sm:text-sm">
                {{ $description }}
            </p>
        </x-stack>
    </x-group>

    <form
        class="w-full"
        method="post"
        {{ $attributes }}
    >
        @csrf
        @method('delete')

        <x-stack class="w-full justify px-8 py-2 space-y-2">
            {{ $slot }}
        </x-stack>

        <x-group class="w-full justify-end space-x-3 pb-4 px-5 max-sm:mt-4">
            <x-button
                class="h-10 bg-transparent hover:bg-danger-200 text-danger border border-danger hover:text-white-fix space-x-3 px-5 max-sm:flex-1"
                x-on:click="close()"
            >
                Batal
            </x-button>

            <x-button
                class="h-10 bg-danger-100 text-white-fix hover:bg-danger-200 border border-danger-100 hover:text-white-fix space-x-3 px-5 max-sm:flex-1"
                x-bind:disabled="!{{ $submitButtonModel ?? 'true' }}"
                type="submit"
            >
                Hapus
            </x-button>
        </x-group>
    </form>
</x-base-modal>
