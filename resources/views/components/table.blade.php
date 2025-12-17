@php
    $useNumbering = $attributes->get('useNumbering', false);
    $useFiltering = $attributes->get('useFiltering', false);
    $useSearching = $attributes->get('useSearching', false);
    $usePagination = $attributes->get('usePagination', false);
    $columns = $attributes->get('columns', []);
    $data = $attributes->get('data', []);
@endphp

<x-stack class="w-full space-y-2">
    <x-group class="w-full justify-between">
        @if ($useFiltering)
            <x-group>
                <x-button
                    class="px-3 text-primary bg-surface-100 rounded-lg hover:bg-surface-200 hover:text-accent space-x-2"
                >
                    <i class="ph ph-funnel text-2xl"></i>
                    <span>Tambah Filter</span>
                </x-button>
            </x-group>
        @else
            <span></span>
        @endif

        @if ($useSearching)
            <form
                class="flex flex-row space-x-2"
                x-data="{ search: new URLSearchParams(location.search).get('search') }"
                x-on:submit.prevent="
                    const params = new URLSearchParams(location.search);
                    params.set('search', search);
                    history.pushState({}, '', `${location.pathname}?${params.toString()}`);
                "
            >
                <x-input.text
                    placeholder="Cari"
                    x-model="search"
                />

                <x-button
                    class="px-3 text-white-fix rounded-lg"
                    type="submit"
                >
                    <i class="ph ph-magnifying-glass text-2xl"></i>
                </x-button>

            </form>
        @endif

    </x-group>


    <x-stack class="w-full ring-inset relative overflow-x-auto rounded-lg border-b-[1px]">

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
                            <span>
                                No
                            </span>
                        </th>
                    @endif

                    @foreach ($columns as $item)
                        <th
                            scope="col"
                            role="header"
                            class="p-3 {{ $item['class'] ?? '' }}"
                        >
                            <x-group
                                class="w-full flex-nowrap"
                                justify="between"
                            >
                                <span
                                    class="font-bold flex flex-wrap text-start">{{ $item['title'] }}</span>

                                @if ($item['sortable'])
                                    <x-button
                                        class="w-fit h-fit bg-transparent text-accent py-0 px-2 hover:text-warning-100"
                                    >
                                        <i class="ph-bold ph-caret-up-down text-lg "></i>
                                    </x-button>
                                @endif

                            </x-group>
                        </th>
                    @endforeach

                </tr>

            </thead>

            <tbody>
                @foreach ($data as $item)
                    <tr class="border">
                        @if ($useNumbering)
                            <td class="table-number text-center border-r-[1px]">
                                {{ $loop->iteration }}.
                            </td>
                        @endif
                        @foreach ($columns as $column)
                            <td
                                role="data"
                                class="p-3"
                            >
                                {!! $item[$column['key']] !!}
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>

        </table>

    </x-stack>

</x-stack>
