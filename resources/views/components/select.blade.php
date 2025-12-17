@props([
    'label' => null,
    'description' => null,
    'error' => null,
    'searchable' => false,
    'required' => false,
    'placeholder' => 'Pilih sebuah opsi...',
    'emptyMessage' => 'Tidak terdapat data yang sesuai.',
    'disabled' => false,
    'data' => [],
    'name' => null,
    'value' => null,
    'selectTable',
])

@php
    $defaultClass =
        'NPE-Select relative w-full h-11 bg-surface-200/80 border border-base-300 rounded-lg px-3 py-2 my-1 text-black focus:outline-primary focus:bg-white-fix focus:text-black-fix group ' .
        ($disabled ? 'bg-gray-100/30 text-gray-100/80 border-gray-200/40 ' : '') .
        (strlen($error) > 1 ? 'border-danger-300/80 text-red-500/80 focus:ring-danger' : ' ');
@endphp

<x-stack
    class="w-full"
    x-id="['wrapper', 'select']"
    x-bind:id="$id('wrapper')"
    x-data="SelectWrapper()"
    x-on:click.away="open = false"
>

    @isset($label)
        <label
            class="font-semibold {{ $disabled ? 'text-gray-100/90' : '' }}"
            x-bind:class="focus ? 'text-primary' : 'text-black/70'"
            for="{{ $attributes->get('id') }}"
        >
            {{ $label }}

            @if ($required)
                <span class="text-danger-300">*</span>
            @endif

        </label>
    @endisset

    @isset($description)
        <span class="text-xs text-black/50">
            {{ $description }}
        </span>
    @endisset

    <select
        {{ $attributes->twMerge('hidden') }}
        x-ref="selectEl"
        x-on:change="() => {
            @isset($selectTable)
                $el.dispatchEvent(new Event('{{$selectTable}}'))
            @endif
            preview = $el.options[$el.selectedIndex].text
            open = false
        }"
    >
        <option></option>

        @foreach ($data as $item)
            <option
                value="{{ $item['value'] }}"
                :key="$item['value']"
            >
                {{ $item['label'] }}
            </option>
        @endforeach

    </select>

    <button
        class="{{ $defaultClass }}"
        type="button"
        x-on:focus="focus = true"
        x-on:blur="focus = false"
        x-on:click="open = !open"
        x-bind:class="focus ? 'border-2 border-primary' : ''"
        x-data="{ selectList: @js($data) }"
        x-effect="() => {
            $refs.selectEl.dispatchEvent(new Event('change'))
            if ($refs.selectEl.value) {
                preview = $refs.selectEl.options[$refs.selectEl.selectedIndex].text
            }
        }"
        @if ($disabled)
        disabled
        @endif
        >
        <x-box class="text-start text-nowrap relative pr-5 text-ellipsis truncate">
            <template x-if="preview">
                <x-text x-text="preview" />
            </template>

            <template x-if="!preview">
                <span class="text-black/50 group-focus:text-base-300">
                    {{ $placeholder }}
                </span>
            </template>

            <i
                class="absolute top-1 right-1 ph-bold ph-caret-down transform transition-transform {{ $disabled ? 'text-base-300' : 'text-primary' }}"
                x-bind:class="open ? 'transform rotate-180' : ''"
            ></i>
        </x-box>
    </button>

    <x-box
        class="w-full relative"
        x-show="open"
        x-cloak
        x-data="{
            selections: false,
            overflowed: false,
            position: 0,
            offsetTop: 0,
            offsetBottom: 0,
            wrapperID: $id('wrapper'),
        }"
        x-init="() => {
            $nextTick(() => selections = true)
        }"
        x-effect="() => {
            offsetTop = document.getElementById(wrapperID).getBoundingClientRect().top;
            offsetBottom = window.innerHeight - offsetTop;
            overflowed = offsetBottom < 256 && offsetTop > 256;
        }"
    >
        <ul
            class="w-full max-h-[16rem] absolute z-[1] origin-top-left  rounded-lg bg-white border border-base-300/60 overflow-x-hidden overflow-y-auto shadow-lg"
            x-bind:class="{ 'bottom-0 right-0 mb-12': overflowed }"
            x-ref="listRef"
            x-show="selections"
            x-transition:enter="transition-all ease-in duration-200"
            x-transition:enter-start="opacity-0 translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-on:click.outside="open = false"
        >
            @if ($searchable)
                <input
                    type="text"
                    class="w-full border-base-300/40 p-2 focus:border-transparent focus:ring-base-300 focus:ring-2 bg-white focus:bg-white-fix focus:text-black-fix"
                    x-model="search"
                    placeholder="Cari..."
                    autocomplete="one-time-code"
                    autofocus="autofocus"
                />
            @endif

            @foreach ($data as $item)
                <li
                    class="p-2 cursor-pointer w-full hover:bg-primary-100 hover:text-white-fix"
                    x-on:click="selectList('{{ $item['value'] }}')"
                    :key="$item['value']"
                    tabindex="0"
                    x-bind:class="{
                        'bg-primary-100 text-white-fix': $refs.selectEl
                            .value === '{{ $item['value'] }}'
                    }"
                    x-init="() => {
                        if ($refs.selectEl.value === '{{ $item['value'] }}') {
                            preview = $el.textContent
                        }
                    }"
                >
                    {{ $item['label'] }}
                </li>
            @endforeach

            @if (count($data) === 0)
                <li class="p-2 text-black/60">
                    {{ $emptyMessage }}
                </li>
            @endif
        </ul>
    </x-box>

    @if (isset($error) && strlen($error) > 1)
        <span class="text-xs text-danger-300/80 my-1">
            {{ $error }}
        </span>
    @endif

    @once
        @push('scripts')
            <script>
                const SelectWrapper = () => {
                    return {
                        open: false,
                        focus: false,
                        preview: null,
                        search: '',
                        selectList(value) {
                            this.$refs.selectEl.value = value === this.$refs.selectEl.value ? '' : value;
                            this.$refs.selectEl.dispatchEvent(new Event('change'));
                        },
                    }
                }
            </script>
        @endpush
    @endonce

</x-stack>
