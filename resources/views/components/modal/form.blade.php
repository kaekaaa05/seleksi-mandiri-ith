@props([
    'title' => 'Hapus Data?',
    'method' => 'post',
    'submitLabel' => 'Simpan',
    'titleClass' => '',
    'buttonClass' => [
        'cancel' => '',
        'submit' => '',
    ],
    'size' => '3xl',
    'noBackdropClose' => 'false',
    'model',
    'action',
])

<x-base-modal
    model="{{ $model }}"
    title="{{ $title }}"
    size="{{ $size }}"
    boxClass="w-full h-full relative overflow-visible"
    titleClass="[&>span]:text-xl {{ $titleClass }}"
    noBackdropClose="{{ $noBackdropClose }}"
>
    <form
        autocomplete="off"
        {{ $attributes->twMerge('relative flex flex-col w-full h-full') }}
    >
        @csrf
        @method($method)

        <x-stack class="w-full space-y-3 my-3 px-2 sm:px-5 max-sm:flex-1">
            {{ $slot }}
        </x-stack>

        <x-group
            class="bg-base-100 w-full h-fit justify-end space-x-3 px-2 py-5 sm:px-5 [&>button]:rounded-lg"
        >
            <x-button
                class="h-10 bg-transparent hover:text-white-fix space-x-3 px-6 max-sm:flex-1 {{ $buttonClass['cancel'] ? $buttonClass['cancel'] : 'hover:bg-primary-200 text-primary border border-primary' }}"
                x-on:click="close()"
            >
                Batal
            </x-button>

            <x-button
                class="h-10 text-white-fix hover:text-white-fix space-x-3 px-6 max-sm:flex-1 {{ $buttonClass['submit'] ? $buttonClass['submit'] : 'hover:bg-primary-100' }}"
                type="submit"
            >
                {{ $submitLabel }}
            </x-button>
        </x-group>
    </form>
</x-base-modal>
