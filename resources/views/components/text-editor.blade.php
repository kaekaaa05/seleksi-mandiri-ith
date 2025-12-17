@php
    $props = ['label', 'description', 'error', 'disabled']; // Props tambahan, sisanya atribut input biasa (Slot -> Isi Konten)
@endphp

@php
    $disabled = $attributes->get('disabled');
    $error = strval($attributes->get('error'));
    $iconable = $attributes->has('iconable');
    $defaultClass = 'NPE-Input-Text-Editor w-full rounded-lg [&>.ql-editor]:rounded-lg [&>.ql-editor]:bg-surface-200/80 [&>.ql-editor]:min-h-60 [&>.ql-editor]:border [&>.ql-editor]:border-base-300 my-1 text-black border-base-300 [&>.ql-editor]:focus:outline-primary [&>.ql-editor]:focus:bg-white-fix focus:text-black-fix ' . (strlen($error) > 1 ? 'border-danger-300/80 text-red-500/80 focus:ring-danger' : ' ');

    $editorRef = Reference::generate('textEditor');
@endphp

<x-stack
    class="w-full [&>.ql-toolbar]:mb-3"
    x-data="{ focus: false }"
>

    @isset($label)
        <label
            class="font-semibold"
            x-bind:class="focus ? 'text-primary' : 'text-black/70'"
            for="{{ $attributes->get('id') }}"
        >
            {{ $label }}

            @if ($attributes->get('required'))
                <span class="text-danger-300">*</span>
            @endif

        </label>
    @endisset

    @isset($description)
        <span class="text-xs text-black/50">{{ $description }}</span>
    @endisset

    <x-box
        {{ $attributes->twMerge($defaultClass) }}
        x-ref="{{ $editorRef }}"
        x-init="() => {
            quill = new Quill($refs['{{ $editorRef }}'], {
                theme: 'snow',
                placeholder: 'Tulis Konten disini',
                modules: {
                    toolbar: [
                        ['bold', 'italic', 'underline', 'strike'],
                        ['blockquote', 'code-block'],
                        ['link', 'image'],
                        [{ 'header': 1 }, { 'header': 2 }],
                        [{ 'list': 'ordered' }, { 'list': 'bullet' }, { 'list': 'check' }],
                        [{ 'size': ['small', false, 'large', 'huge'] }],
                    ],
                },
            });
            quill.on('text-change', () => {
                {{ $model }} = quill.root.innerHTML;
            });
        }"
    >
        {{ $slot }}
    </x-box>

    @if (isset($error) && strlen($error) > 1)
        <span class="text-xs text-danger-300/80 my-1">{{ $error }}</span>
    @endif

</x-stack>
