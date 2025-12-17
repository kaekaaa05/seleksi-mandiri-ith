<x-user.admin x-data="{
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
        pilihan_3: null,
        pilihan_4: null,
        gelombang: null
    },
    select(id, nama_lengkap, nomor_ujian, kelas, nilai, status_ujian, program_studi, pilihan_1, pilihan_2, pilihan_3, pilihan_4, gelombang, certificate, isHasCertificate) {
        this.selected.id = id
        this.selected.nama_lengkap = nama_lengkap
        this.selected.nomor_ujian = nomor_ujian
        this.selected.kelas = kelas
        this.selected.nilai = nilai
        this.selected.status_ujian = status_ujian
        this.selected.program_studi = program_studi
        this.selected.pilihan_1 = pilihan_1
        this.selected.pilihan_2 = pilihan_2
        this.selected.pilihan_3 = pilihan_3
        this.selected.pilihan_4 = pilihan_4
        this.selected.gelombang = gelombang
        $wire.updateCertificate(certificate, isHasCertificate)
    },
    toggleCreate() {
        this.createModal = !this.createModal
    },
    toggleEdit() {
        this.editModal = !this.editModal
    },
    toggleUpdateScores() {
        this.updateScoresModal = !this.updateScoresModal
    },
}">
    <x-stack class="panel-root">

        <x-box-wrapper class="section-box">

            <x-group class="justify-between w-full md:space-x-3">

                <h1 class="text-3xl font-bold text-primary">
                    Daftar Kelas
                </h1>

                <x-group class="flex gap-2">
                    <x-button
                        class="gap-3 px-3 bg-green-600 hover:bg-green-700 text-white-fix"
                        x-on:click="toggleUpdateScores()"
                    >
                        <i class="text-2xl ph ph-file-xls"></i>
                        <span>Update Nilai dan Kelulusan</span>
                    </x-button>

                    <x-button
                        class="items-center gap-4 px-4 bg-transparent border text-primary hover:bg-primary-200 hover:text-white-fix border-primary md:rounded-lg"
                        x-on:click="toggleCreate()"
                    >
                        <span>
                            Tambah Kelas
                        </span>
                        <i class="text-xl ph-bold ph-plus"></i>
                    </x-button>

                </x-group>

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
                                x-on:click="navigate('{{ route('admin.selections.classes.detail', $class['id']) }}')"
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
            <livewire:tables.admin.selections.classes :key="$table_key" />
        </x-box-wrapper>

    </x-stack>

    <x-modal.form
        title="Tambah Kelas"
        model="createModal"
        size="4xl"
        x-on:submit.prevent="() => {
            $wire.create(postData)
            close()
        }"
    >
        <x-stack class="w-full gap-3">
            <x-input.text
                label="Nama Kelas"
                placeholder="Nama Kelas"
                required
                x-model="postData.name"
            />
            <x-input.date
                label="Tanggal Ujian"
                placeholder="Tanggal Ujian"
                required
                x-model="postData.date"
            />

            <x-stack class="w-full">
                <x-group class="font-bold text-black/80">
                    <x-text>Waktu Ujian (Gunakan Format 24 Jam)</x-text>
                    <span class="mx-1 text-danger">*</span>
                </x-group>

                <x-group
                    class="w-full gap-3"
                    grow
                >
                    <x-group
                        class="gap-2 [&>*]:mt-auto"
                        grow
                    >
                        <x-input.text
                            label="Mulai"
                            placeholder="Jam"
                            x-model="postData.start_time_hour"
                        />
                        <x-input.text
                            placeholder="Menit"
                            x-model="postData.start_time_minute"
                        />
                    </x-group>

                    <x-divider class="mt-5 border-dotted border-gray-600/40 max-md:hidden" />

                    <x-group
                        class="gap-2 [&>*]:mt-auto"
                        grow
                    >
                        <x-input.text
                            label="Berakhir"
                            placeholder="Jam"
                            x-model="postData.end_time_hour"
                        />
                        <x-input.text
                            placeholder="Menit"
                            x-model="postData.end_time_minute"
                        />
                    </x-group>

                </x-group>

            </x-stack>

            <x-grid class="w-full gap-3 md:grid-cols-2 md:gap-6">
                <x-input.text
                    label="Ruang Ujian"
                    placeholder="Ruang Ujian"
                    required
                    x-model="postData.exam_room"
                />

                <x-input.text
                    label="Kuota Kelas"
                    placeholder="Kuota Kelas"
                    required
                    x-model="postData.quota"
                />
            </x-grid>

            <x-select
                label="Status Kelas"
                placeholder="Status Kelas (Luring/Daring)"
                required
                :data="[
                    [
                        'value' => 'true',
                        'label' => 'Daring (Online)',
                    ],
                    [
                        'value' => 'false',
                        'label' => 'Luring (Offline)',
                    ],
                ]"
                x-model="postData.is_online"
            />

        </x-stack>

    </x-modal.form>

    <x-modal.form
        model="editModal"
        title="Edit Kelas Peserta"
        titleClass="bg-info-100"
        x-on:submit.prevent="() => {
            $wire.store(selected)
            close()
        }"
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
            <x-input.text
                label="Pilihan 3"
                x-model="selected.pilihan_3"
                required
                disabled
            />
            <x-input.text
                label="Pilihan 4"
                x-model="selected.pilihan_4"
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
    </x-modal.form>

    <x-modal.form
        title="Update Nilai dan Kelulusan Peserta"
        model="updateScoresModal"
        novalidate
        enctype="multipart/form-data"
        x-on:submit.prevent="() => {
            $wire.updateScores()
            close()
        }"
    >
        <x-stack class="w-full gap-4">
            <x-input.file
                label="Data Camaba"
                wire:model="fileNilai"
            />
            <p wire:loading>Proses sedang berlangsung...</p>
        </x-stack>

    </x-modal.form>
</x-user.admin>
