<x-stack
    class="w-full space-y-2"
    x-data="{ filtering: false }"
>
    <x-group class="w-full space-x-2 {{ $useFiltering ? 'justify-between' : '' }}">
        @if ($useFiltering)
            <x-group class="flex-1 space-x-2 max-md:w-full">

                @php
                    $filter = collect($filter)
                        ->filter(function ($item) {
                            return is_array($item) ? $item['value'] : $item;
                        })
                        ->toArray();
                @endphp

                @if (count($filter) > 0)
                    <x-button
                        class="px-2 space-x-2 bg-transparent border rounded-lg border-danger-100 text-danger-100 hover:bg-danger-100 hover:text-white-fix"
                        wire:click="clearFilter"
                        wire:target='filter, clearFilter'
                        wire:loading.attr='disabled'
                    >
                        <i class="text-2xl ph ph-trash"></i>
                        <span>Bersihkan Filter</span>
                    </x-button>
                @else
                    <x-button
                        class="px-3 space-x-2 rounded-lg NPE-Table-filter text-primary bg-surface-100 hover:bg-surface-200 hover:text-accent"
                        x-on:click="filtering = !filtering"
                        wire:target='filter, filterBy'
                        wire:loading.attr='disabled'
                    >
                        <x-mini-loader
                            wire:target='filter, filterBy'
                            wire:loading.class.remove='hidden text-primary'
                        />
                        <i
                            class="text-2xl ph ph-funnel"
                            wire:target='filter, filterBy'
                            wire:loading.class='hidden'
                        ></i>
                        <x-text>Tambah Filter</x-text>
                    </x-button>
                @endif


                @if (count($filter) > 0)
                    @foreach ($filter as $key => $item)
                        @php
                            $value = is_array($item) ? $item['value'] : $item;
                        @endphp
                        @if ($value)
                            <x-button
                                class="px-3 space-x-2 rounded-lg text-primary bg-base-200 hover:bg-surface-200 group"
                                wire:click="removeFilter('{{ $key }}')"
                                wire:target='removeFilter'
                                wire:loading.attr='disabled'
                            >
                                <i
                                    wire:target='removeFilter'
                                    wire:loading.class.remove='group-hover:text-danger group-hover:font-bold'
                                    class="text-2xl ph ph-x group-hover:text-danger group-hover:font-bold"
                                ></i>
                                <span>{{ is_array($item) ? $item['label'] : $item }}</span>
                            </x-button>
                        @endif
                    @endforeach
                @endif
            </x-group>
        @else
            <span></span>
        @endif

        @if ($useSearching)
            <x-group class="gap-3 {{ !$useFiltering ? 'w-full' : '' }}">
                <x-mini-loader
                    wire:target='search'
                    wire:loading.class.remove='hidden'
                />
                <form
                    class="flex flex-row space-x-2 mb-auto {{ !$useFiltering ? 'w-full' : '' }}"
                    x-data="{ query: '' }"
                    x-on:submit.prevent="$wire.search(query)"
                    wire:target='search'
                    wire:loading.attr='disabled'
                >
                    <x-input.text
                        placeholder="Cari"
                        x-model="query"
                        iconable
                    >
                        <x-button
                            onclick="event.cancelBubble = true;"
                            class="px-0 text-black text-opacity-50 bg-transparent w-fit h-fit hover:text-opacity-100 hover:cursor-pointer"
                            x-show="query != ''"
                            x-on:click="() => {
                        query = ''
                        $wire.search(query)
                    }"
                        >
                            <i class="text-lg ph ph-x"></i>
                        </x-button>
                    </x-input.text>

                    <x-button
                        class="px-3 rounded-lg text-white-fix"
                        type="submit"
                        wire:target='search'
                        wire:loading.attr='disabled'
                    >
                        <i class="text-2xl ph ph-magnifying-glass"></i>
                    </x-button>

                </form>
            </x-group>
        @endif
    </x-group>

    <x-stack
        class="w-full ring-inset relative overflow-x-auto rounded-lg border-b-[1px] scrollbar-thin scrollbar-track-zinc-300 scrollbar-thumb-primary"
    >
        <table
            class="table min-w-full"
            cellpadding="5"
        >
            <thead class="rounded-t-lg">
                <tr
                    class="bg-primary text-white-fix [&>th>div]:py-1 [&>th]:leading-4 [&>th]:tracking-wider border">
                    @if ($useNumbering)
                        <th
                            scope="col"
                            class="w-0 min-w-12"
                        >
                            <span>No</span>
                        </th>
                    @endif

                    @foreach ($columns as $item)
                        <th
                            scope="col"
                            role="header"
                            class="NPE-Table-header-root p-3 group {{ $item['class'] ?? '' }} {{ $item['sortable'] ? 'hoverable hover:bg-primary-200' : ' ' }}"
                            x-bind:class="{
                                'cursor-pointer': {{ $item['sortable'] ? 'true' : 'false' }}
                            }"
                            x-on:click="() => {
                                if ($refs['{{ $item['key'] }}']) {
                                    $refs['{{ $item['key'] }}'].click()
                                }
                            }"
                        >
                            <x-group
                                class="w-full flex-nowrap "
                                justify="between"
                            >
                                <span
                                    class="flex flex-wrap font-bold select-none text-start">{{ $item['title'] }}</span>

                                @if ($item['sortable'])
                                    <x-button
                                        class="px-2 py-0 bg-transparent pointer-events-none w-fit h-fit text-accent group-hover:text-warning-100"
                                        wire:click="sortBy('{{ $item['key'] }}')"
                                        wire:target="sortBy('{{ $item['key'] }}')"
                                        wire:loading.attr="disabled"
                                        wire:loading.class="!bg-transparent !text-gray-500"
                                        x-ref="{{ $item['key'] }}"
                                    >
                                        <i
                                            class="text-lg ph-bold"
                                            x-bind:class="{
                                                'ph-caret-up': $wire.sortField ==
                                                    '{{ $item['key'] }}' && $wire.sortDirection ==
                                                    'ASC',
                                                'ph-caret-down': $wire.sortField ==
                                                    '{{ $item['key'] }}' && $wire.sortDirection ==
                                                    'DESC',
                                                'ph-caret-up-down': $wire.sortField !=
                                                    '{{ $item['key'] }}'
                                            }"
                                        ></i>

                                    </x-button>
                                @endif
                            </x-group>
                        </th>
                    @endforeach
                </tr>
            </thead>

            <tbody>
                @if (count($data) == 0)
                    <tr class="h-[12rem]">
                        <td
                            class="text-center"
                            colspan="{{ count($columns) + ($useNumbering ? 1 : 0) }}"
                        >
                            <span class="text-gray-400">
                                Tidak terdapat data yang ditemukan atau sesuai.
                            </span>
                        </td>
                    </tr>
                @endif

                @foreach ($data as $item)
                    <tr
                        class="border"
                        key="{{ $loop->index }}"
                    >
                        @if ($useNumbering)
                            <td class="table-number text-center border-r-[1px]">
                                @if ($usePagination)
                                    {{ $loop->iteration + $perPage * ($pagination->currentPage() - 1) }}.
                                @else
                                    {{ $loop->iteration }}.
                                @endif
                            </td>
                        @endif

                        @foreach ($columns as $column)
                            <td
                                role="data"
                                class="p-3 text-black/70 {{ $column['class'] ?? '' }}"
                            >
                                {!! $item[$column['key']] !!}
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    </x-stack>

    @if ($usePagination)
        <x-group class="items-center justify-center w-full my-6 space-x-4">
            @if ($pagination->onFirstPage())
                <x-button
                    class="px-4 text-sm font-light md:space-x-2"
                    disabled
                >
                    <i class="text-lg font-extrabold ph ph-arrow-left"></i>
                    <span class="max-md:hidden">
                        Sebelumnya
                    </span>
                </x-button>
            @else
                <x-button
                    class="px-4 text-sm font-light md:space-x-2"
                    wire:click="previousPage"
                    wire:target="previousPage"
                    wire:loading.attr="disabled"
                >
                    <i class="text-lg font-extrabold ph ph-arrow-left"></i>
                    <span class="max-md:hidden">
                        Sebelumnya
                    </span>
                </x-button>
            @endif

            @for ($page = 1; $page <= $pagination->lastPage(); $page++)
                @if ($page == $pagination->currentPage())
                    <x-button
                        class="px-4 text-sm font-light md:px-4 text-white-fix hover:cursor-not-allowed"
                    >
                        <span>
                            {{ $page }}
                        </span>
                    </x-button>
                @elseif (abs($page - $pagination->currentPage()) <= 2 || $page == $pagination->lastPage() || $page == 1)
                    <button
                        class="text-sm font-light md:px-4 hover:text-primary hover:font-bold"
                        wire:click="gotoPage({{ $page }})"
                        wire:target="gotoPage"
                        wire:loading.attr="disabled"
                    >
                        {{ $page }}
                    </button>
                @elseif (abs($page - $pagination->currentPage()) == 3)
                    <span>
                        ...
                    </span>
                @endif
            @endfor

            @if ($pagination->hasMorePages())
                <x-button
                    class="px-4 text-sm font-light md:space-x-2"
                    wire:click="nextPage"
                    wire:target="nextPage"
                    wire:loading.attr="disabled"
                >
                    <i class="text-lg font-extrabold ph ph-arrow-right"></i>
                    <span class="max-md:hidden">
                        Selanjutnya
                    </span>
                </x-button>
            @else
                <x-button
                    class="px-4 text-sm font-light md:space-x-2"
                    disabled
                >
                    <i class="text-lg font-extrabold ph ph-arrow-right"></i>
                    <span class="max-md:hidden">
                        Selanjutnya
                    </span>
                </x-button>
            @endif

        </x-group>
    @endif

    @if ($useFiltering)
        <x-base-modal
            title="Filter Data"
            model="filtering"
            contentClass="px-5 py-4"
        >

            <x-group class="space-x-2">
                <i class="text-xl ph ph-funnel"></i>
                <span class="mb-1 text-xl font-bold">
                    Filter Tabel
                </span>
            </x-group>

            <span class="my-1 text-gray-300">
                Filter data menggunakan kolom yang tersedia untuk mendapatkan batasan data yang
                lebih spesifik.
            </span>

            <form
                class="w-full py-2 space-y-3"
                x-data="{
                    filters: {
                        @foreach ($columns as $column)
                            @if ($column['filterable'])
                                @if (isset($column['data']) && count($column['data']) > 0)
                                '{{ $column['key'] }}': {
                                    label: '',
                                    value: '',
                                },
                                @else 
                                '{{ $column['key'] }}': '',
                                @endif
                            @endif @endforeach
                    },
                }"
                x-on:submit.prevent="() => {
                    $wire.filterBy(filters)
                    close()
                }"
            >
                @foreach ($columns as $column)
                    @if ($column['filterable'])
                        <x-grid class="items-center w-full md:grid-cols-3">
                            <span class="col-span-1 font-bold">{{ $column['title'] }}</span>
                            <x-box class="col-span-2">
                                @if (isset($column['data']) && count($column['data']) > 0)
                                    <x-select
                                        placeholder="Pilih {{ $column['title'] }}"
                                        :data="$column['data']"
                                        x-model="filters['{{ $column['key'] }}']['value']"
                                        selectTable="zabil"
                                        x-on:zabil="filters['{{ $column['key'] }}']['label'] = $el.options[$el.selectedIndex].text"
                                    />
                                @else
                                    <x-input.text
                                        placeholder="Masukkan batasan {{ $column['title'] }}"
                                        x-model="filters['{{ $column['key'] }}']"
                                    />
                                @endif
                            </x-box>
                        </x-grid>
                    @endif
                @endforeach

                <x-group class="justify-end w-full">
                    <x-button
                        class="px-3 space-x-2 rounded-lg hover:bg-surface-200 hover:text-accent"
                        type="submit"
                    >
                        <i class="text-2xl ph ph-plus"></i>
                        <span>Terapkan Filter</span>
                    </x-button>
                </x-group>
            </form>
        </x-base-modal>
    @endif
</x-stack>
