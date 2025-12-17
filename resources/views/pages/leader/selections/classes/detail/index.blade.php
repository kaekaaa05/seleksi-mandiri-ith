<x-user.leader>
    <x-slot name="header">
        <x-group class="space-x-2 [&>*]:select-none">
            <a
                class="hover:text-primary"
                href="{{ route('leader.selections.classes') }}"
                wire:navigate
            >
                Daftar Kelas
            </a>
            <span>
                /
            </span>
            <span class="font-bold text-accent">
                {{ $class['name'] }}
            </span>
        </x-group>
    </x-slot>

    <x-stack class="panel-root">

        <x-box-wrapper class="section-box">
            <x-stack class="w-full">
                <x-group class="justify-between w-full gap-3">
                    <x-group class="gap-3 [&>*]:md:text-4xl">
                        <x-button
                            class="p-0 text-2xl text-gray-500 bg-transparent hover:text-accent"
                            x-on:click="navigate('{{ route('leader.selections.classes') }}')"
                        >
                            <i class="ph ph-arrow-left"></i>
                        </x-button>
                        <h1 class="text-2xl font-bold text-primary">
                            Kelas {{ $class['name'] }}
                        </h1>
                    </x-group>
                </x-group>

                <x-stack class="w-full mt-3 space-y-3">
                    <x-record label="Jadwal Ujian">
                        {{ $class['date'] }}
                    </x-record>
                    <x-record label="Waktu">
                        {{ $class['time_start']['hour'] }}:{{ $class['time_start']['minute'] }} -
                        {{ $class['time_end']['hour'] }}:{{ $class['time_end']['minute'] }}
                    </x-record>
                    <x-record label="Ruang Ujian">
                        {{ $class['room'] }}
                    </x-record>
                    <x-record label="Jenis Ujian">
                        {{ $class['is_online'] ? 'Online' : 'Offline' }}
                    </x-record>
                    <x-record label="Kouta Tersedia">
                        {{ $class['quota'] }}
                    </x-record>
                </x-stack>
            </x-stack>
        </x-box-wrapper>

        <x-box-wrapper class="section-box">
            <x-stack class="space-y-3">
                <h1 class="text-lg font-bold md:text-2xl text-primary">
                    Peserta Ujian
                </h1>
                <livewire:tables.leader.selections.class-detail :key="$table_test" classID="{{ $classID }}" />
            </x-stack>
        </x-box-wrapper>
    </x-stack>
</x-user.leader>
