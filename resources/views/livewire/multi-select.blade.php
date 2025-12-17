<div
    class="NPE-Multi-Select-Wrapper relative min-w-full w-0 h-full"
    @click.outside="$wire.close()"
    x-on:keydown.escape.window="$wire.close()"
>
    <select
        class="hidden"
        name="{{ $name }}"
        multiple
        @isset($required) required @endisset
    >
        @if ($selectedIDs)
            @foreach ($selectedIDs as $value)
                <option
                    value="{{ $value }}"
                    selected
                >
                    {{ $selectedNames[$loop->index] }}
                </option>
            @endforeach
        @endif
    </select>

    <button
        class="{{ $defaultClass }}"
        x-data="{ focus: false }"
        x-on:focus="focus = true"
        x-on:blur="focus = false"
        @if ($disabled) disabled @endif
        wire:click="toggle"
        style="min-height: 2.6rem;"
        type="button"
    >
        @if ($selectedNames)
            <x-group class="items-center max-w-fit gap-x-2 gap-y-1 my-1 pr-8 hover:cursor-default">
                @foreach ($selectedNames as $item)
                    <x-group
                        class="border border-base-300 px-3 rounded-full items-center space-x-2 h-auto text-sm z-[1] bg-primary/70 text-white-fix"
                        onclick="event.cancelBubble = true;"
                    >
                        <span class="my-auto">{{ $item }}</span>
                        <span
                            class="text-md mt-1 hover:cursor-pointer"
                            wire:click="deselect('{{ $loop->index }}')"
                        >
                            <i class="ph-bold ph-x"></i>
                        </span>
                    </x-group>
                @endforeach
            </x-group>
        @else
            <span class="text-black/50 group-focus:text-base-300">{{ $placeholder }}</span>
        @endif
    </button>

    @if ($selectedIDs)
        <i
            class="absolute top-0 translate-y-1/2 right-10 my-[0.2rem] ph-bold ph-trash text-lg text-danger hover:cursor-pointer hover:text-danger/70"
            wire:click="clear"
            ></i>
    @endif

    <i
        class="absolute translate-y-1/2 my-1 top-0 right-0 items-center mx-3 ph-bold pointer-events-none hover:cursor-pointer {{ $open ? 'ph-caret-up' : 'ph-caret-down' }} {{ $disabled ? 'text-base-300' : 'text-primary' }}"></i>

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
                @php
                    $selected = in_array($item['value'], $selectedIDs);
                @endphp

                <li
                    class="border border-base-300/40 p-1 cursor-pointer hover:bg-primary/60 hover:text-white-fix "
                    @click="$wire.select('{{ $item['value'] }}', '{{ $item['label'] }}')"
                >
                    <x-group class="items-center space-x-4">
                        <i
                            class="ph-bold ph-check text-primary {{ !$selected ? 'hidden' : '' }}"></i>
                        <span>{{ $item['label'] }}</span>
                    </x-group>
                </li>
            @endforeach

        </ul>
    @endif
</div>
