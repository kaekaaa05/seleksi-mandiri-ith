<x-user.operator-sm x-data="{
    editModal: false,
    selectedUser: null,
    selected: {
        id: null,
        nama_lengkap: null,
        nomor_ujian: null,
        kelas: null,
        jadwal_ujian: null,
        nilai: null,
        status_ujian: null,
        program_studi: null,
    },
    select(id, nama_lengkap, nomor_ujian, kelas, nilai, status_ujian, program_studi, pilihan_1, pilihan_2, gelombang, certificate, isHasCertificate) {
        this.selected.id = id
        this.selected.nama_lengkap = text(nama_lengkap)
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
    toggleEdit() {
        this.editModal = !this.editModal
    },
}">
    <x-stack class="w-full gap-y-3 max-md:p-7">
        <x-box-wrapper class="w-full p-10 shadow-xl">
            <span class="text-4xl font-semibold text-primary">Daftar Kelas</span>
        </x-box-wrapper>


        <x-box-carousel length="{{ count($classes) }}">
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
                                x-on:click="navigate('{{ route('operator.sm.exam.class-detail', $class['id']) }}')"
                            >
                                <x-text x-text="'Selengkapnya'" />
                                <i class="text-xl ph ph-arrow-right"></i>
                            </x-button>
                        </x-group>
                        <x-stack class="w-full [&>*]:text-lg">
                            <x-record label="Hari / Tanggal">{{ $class['date']->format('d-m-Y') }}</x-record>
                            <x-record label="Waktu">{{ $class['time'] }}</x-record>
                            <x-record label="Ruang Kelas">{{ $class['room'] }}</x-record>
                            <x-record label="Jenis Ujian">{{ $class['is_online'] ? 'Online' : 'Offline' }}</x-record>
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

        <x-box-wrapper class="w-full p-10 shadow-xl">
            <x-stack class="w-full gap-y-3">
                <span class="text-3xl font-semibold text-primary">Peserta Ujian</span>
                <livewire:tables.operator.sm.exam.listClass :key="$table_key" />
            </x-stack>
        </x-box-wrapper>
    </x-stack>

    <x-modal.form
        title="Edit Data Peserta Lulus"
        titleClass="bg-info-100"
        model="editModal"
        x-on:submit.prevent="() => {
            $wire.store(selected)
            close()
        }"
        submitLabel="Edit"
    >
        <x-grid class="w-full gap-3 md:grid-cols-2 md:gap-6">
            <x-input.text
                label="Nama Lengkap"
                x-model="selected.nama_lengkap"
                disabled
            />
            <x-input.text
                label="Nomor Ujian"
                x-model="selected.nomor_ujian"
                disabled
            />
            <x-input.text
                label="Pilihan 1"
                x-model="selected.pilihan_1"
                required
                disabled
            />
            <x-input.text
                label="Pilihan 2"
                x-model="selected.pilihan_2"
                required
                disabled
            />
            <x-select
                label="Kelas"
                x-model="selected.kelas"
                :data="$class_options"
            />
            <x-input.text
                label="Nilai"
                x-model="selected.nilai"
                required
            />
            <x-select
                label="Status Ujian"
                x-model="selected.status_ujian"
                :data="$status_ujian"
            />
            <x-select
                label="Gelombang"
                x-model="selected.gelombang"
                :data="Options::waveExam()"
            />
        </x-grid>
        <x-select
            label="Program Studi yang dilulusi"
            x-model="selected.program_studi"
            :data="Options::studyProgramWithQuota()"
        />
        <x-group class="items-center w-full gap-3 {{ $isHasCertificate ? '' : 'hidden' }}">
            <x-mini-loader wire:loading />
            <x-box class="flex-1 w-fit">
            <x-input.file
                label="Sertifikat"
                accept="image/*,application/pdf"
                viewable
                viewonly
                :fileName="$certificate"
            />
            </x-box>
        </x-group>
    </x-model.form>

</x-user.operator-sm>
