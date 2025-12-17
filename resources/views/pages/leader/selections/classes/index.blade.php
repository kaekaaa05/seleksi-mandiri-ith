<x-user.leader x-data="{
    createModal: false,
    editModal: false,
    updateScoresModal: false,
    postData: {
        name: null,
        date: null,
        start_time_hour: null,
        start_time_minute: null,
        end_time_hour: null,
        end_time_minute: null,
        exam_room: null,
        is_online: false,
        quota: 0
    },
    selected: {
        id: null,
        nama_lengkap: null,
        nomor_ujian: null,
        kelas: null,
        jadwal_ujian: null,
        nilai: null,
        status_ujian: null,
        program_studi: null,
        pilihan_1: null,
        pilihan_2: null,
        gelombang: null
    },
    select(id, nama_lengkap, nomor_ujian, kelas, nilai, status_ujian, program_studi, pilihan_1, pilihan_2, gelombang, certificate, isHasCertificate) {
        this.selected.id = id
        this.selected.nama_lengkap = nama_lengkap
        this.selected.nomor_ujian = nomor_ujian
        this.selected.kelas = kelas
        this.selected.nilai = nilai
        this.selected.status_ujian = status_ujian
        this.selected.program_studi = program_studi
        this.selected.pilihan_1 = pilihan_1
        this.selected.pilihan_2 = pilihan_2
        this.selected.gelombang = gelombang
        $wire.updateCertificate(certificate, isHasCertificate)
    },
}">
    <x-stack class="panel-root">

        <x-box-wrapper class="section-box">

            <x-group class="justify-between w-full md:space-x-3">

                <h1 class="text-3xl font-bold text-primary">
                    Daftar Kelas
                </h1>

            </x-group>

        </x-box-wrapper>

        <x-box-carousel
            length="{{ count($classes) }}"
            wire:key='class_key'
        >
            @if (count($classes) > 0)
                @foreach ($classes as $class)
                    <x-box
                        class="w-full p-5 space-y-3 border rounded-lg border-primary md:p-8 snap-center snap-normal"
                    >
                        <x-group class="justify-between w-full md:gap-3">
                            <x-text class="text-2xl font-bold text-primary">
                                {{ $class['name'] }}
                            </x-text>
                            <x-button
                                class="gap-3 px-4 bg-secondary-100 text-primary-100 hover:text-white-fix hover:bg-primary-100"
                                x-on:click="navigate('{{ route('leader.selections.classes.detail', $class['id']) }}')"
                            >
                                <x-text x-text="'Selengkapnya'" />
                                <i class="text-xl ph ph-arrow-right"></i>
                            </x-button>
                        </x-group>
                        <x-stack class="w-full [&>*]:text-lg">
                            <x-record
                                label="Hari / Tanggal">{{ $class['date']->format('d-m-Y') }}</x-record>
                            <x-record label="Waktu">{{ $class['time'] }}</x-record>
                            <x-record label="Ruang Kelas">{{ $class['room'] }}</x-record>
                            <x-record
                                label="Jenis Ujian">{{ $class['is_online'] ? 'Online' : 'Offline' }}</x-record>
                            <x-record label="Kouta Tersedia">{{ $class['quota'] }}</x-record>
                        </x-stack>
                    </x-box>
                @endforeach
            @else
                <x-group class="gap-3 text-lg text-base-300">
                    <i class="ph ph-info"></i>
                    <x-text>
                        Tidak ada kelas yang tersedia.
                    </x-text>
                </x-group>
            @endif
        </x-box-carousel>

        <x-box-wrapper class="section-box">
            <h1 class="text-2xl font-bold text-primary">
                Peserta Ujian
            </h1>
            <livewire:tables.leader.selections.classes :key="$table_key" />
        </x-box-wrapper>

    </x-stack>
</x-user.leader>
