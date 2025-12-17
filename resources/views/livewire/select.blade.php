<div
    x-init="highlighted = {{ $selectedID ?: 0 }}"
    class="NPE-Select-Wrapper relative w-full"
    @click.outside="$wire.close()"
    x-on:keydown.escape.window="$wire.close()"
>
    <select
        class="hidden"
        name="{{ $name }}"
        @isset($required) required @endisset
    >
        @if ($selectedID && $selectedName)
            <option
                value="{{ $selectedID }}"
                selected
            >
                {{ $selectedName }}
            </option>
        @endif
    </select>

    <button
        class="{{ $defaultClass }}"
        wire:click="toggle"
        type="button"
        x-on:focus="focus = true"
        x-on:blur="focus = false"
        @if ($disabled) disabled @endif
    >
        <x-group
            justify="between"
            class="items-center"
        >
            @if ($selectedID)
                <span>{{ $selectedName }}</span>
            @else
                <span class="text-black/50 group-focus:text-base-300">{{ $placeholder }}</span>
            @endif

            <i
                class="ph-bold {{ $open ? 'ph-caret-up' : 'ph-caret-down' }} mx-1 {{ $disabled ? 'text-base-300' : 'text-primary' }}"></i>
        </x-group>
    </button>

    @if ($open)
        <ul
            class="w-full max-h-[16rem] absolute z-10 rounded-lg bg-white border-[1.5px] border-primary overflow-x-hiddens overflow-y-auto shadow-lg ">
            @if ($searchable)
                <input
                    type="text"
                    wire:model.live="search"
                    class="w-full border-base-300/40 p-2 focus:border-transparent focus:ring-base-300 focus:ring-2 bg-white focus:bg-white-fix focus:text-black-fix"
                    placeholder="Cari..."
                    autocomplete="one-time-code"
                    autofocus="autofocus"
                />
            @endif

            @if (count($items) === 0 && strlen($search) > 0)
                <li class="p-2 text-black/60">Tidak terdapat data yang sesuai.</li>
            @endif

            @foreach ($items as $item)
                <li
                    x-data="{ index: {{ $loop->index }} }"
                    class="border border-base-300/40 p-1 cursor-pointer hover:bg-primary/60 hover:text-white-fix"
                    :class="{
                        'bg-primary/60 text-white-fix': '{{ $item['value'] }}'
                        === '{{ $selectedID }}'
                    }"
                    @click="$wire.select('{{ $item['value'] }}', '{{ $item['label'] }}')"
                >
                    {{ $item['label'] }}
                </li>
            @endforeach

        </ul>
    @endif
</div>
