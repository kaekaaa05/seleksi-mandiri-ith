<x-user.admin
    
    x-data="{
        editPesertaModal: false,
        editKelasModal: false,
        removeKelasModal: false,
        selectedPeserta: {
            id: null,
            nama_lengkap: null,
            nomor_ujian: null,
            kelas: null,
            jadwal_ujian: null,
            nilai: null,
            status_ujian: null,
            pilihan_1: null,
            pilihan_2: null,
            pilihan_3: null,
            pilihan_4: null,
            program_studi: null
        },
        selectPeserta(id, nama_lengkap, nomor_ujian, kelas, nilai, status_ujian, pilihan_1, pilihan_2, pilihan_3, pilihan_4, program_studi) {
            this.selectedPeserta.id = id
            this.selectedPeserta.nama_lengkap = nama_lengkap
            this.selectedPeserta.nomor_ujian = nomor_ujian
            this.selectedPeserta.kelas = kelas
            this.selectedPeserta.nilai = nilai
            this.selectedPeserta.status_ujian = status_ujian
            this.selectedPeserta.pilihan_1 = pilihan_1
            this.selectedPeserta.pilihan_2 = pilihan_2
            this.selectedPeserta.pilihan_3 = pilihan_3
            this.selectedPeserta.pilihan_4 = pilihan_4
            this.selectedPeserta.program_studi = program_studi
        },
        toggleEditPeserta() {
            this.editPesertaModal = !this.editPesertaModal
        },
        toggleEditKelas() {
            this.editKelasModal = !this.editKelasModal
        },
        toggleRemoveKelas() {
            this.removeKelasModal = !this.removeKelasModal
        },
    
    }"
>
    <x-slot name="header">
        <x-group class="space-x-2 [&>*]:select-none">
            <a
                class="hover:text-primary"
                href="{{ route('admin.selections.classes') }}"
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
                            x-on:click="navigate('{{ route('admin.selections.classes') }}')"
                        >
                            <i class="ph ph-arrow-left"></i>
                        </x-button>
                        <h1 class="text-2xl font-bold text-primary">
                            Kelas {{ $class['name'] }}
                        </h1>
                    </x-group>
                    <x-group class="gap-3 ">
                        <x-button
                            class="px-3 bg-transparent border border-danger-100 text-danger-100 hover:bg-danger hover:text-white-fix"
                            x-on:click="toggleRemoveKelas()"
                        >
                            <i class="text-2xl ph ph-trash"></i>
                        </x-button>
                        <x-button
                            class="px-3 bg-transparent border border-warning text-warning-100 hover:bg-warning hover:text-white-fix"
                            x-on:click="toggleEditKelas()"
                        >
                            <i class="text-2xl ph ph-pencil"></i>
                        </x-button>
                        <x-button
                            class="px-3 bg-transparent border border-success text-success-100 hover:bg-success hover:text-white-fix"
                            x-on:click="$wire.exportClassParticipant()"
                        >
                            <i class="text-2xl ph ph-file-xls"></i>
                            <x-mini-loader wire:loading />
                        </x-button>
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
                <livewire:tables.admin.selections.class-detail :key="$table_test" classID="{{ $classID }}" />
            </x-stack>
        </x-box-wrapper>
    </x-stack>

    <x-modal.form
        title="Edit Kelas"
        model="editKelasModal"
        size="4xl"
        x-data="{
            postData: {
                id: '{{ $class['id'] }}',
                name: '{{ $class['name'] }}',
                date: '{{ $class['date'] }}',
                time_start: {
                    hour: '{{ $class['time_start']['hour'] }}',
                    minute: '{{ $class['time_start']['minute'] }}'
                },
                time_end: {
                    hour: '{{ $class['time_end']['hour'] }}',
                    minute: '{{ $class['time_end']['minute'] }}'
                },
                room: '{{ $class['room'] }}',
                is_online: '{{ $class['is_online'] ? 'true' : 'false' }}',
                quota: '{{ $class['quota'] }}'
            }
        }"

        x-on:submit.prevent="() => {
            $wire.update(postData)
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
                    <x-text>Waktu Ujian</x-text>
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
                            x-model="postData.time_start.hour"
                        />
                        <x-input.text
                            placeholder="Menit"
                            x-model="postData.time_start.minute"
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
                            x-model="postData.time_end.hour"
                        />
                        <x-input.text
                            placeholder="Menit"
                            x-model="postData.time_end.minute"
                        />
                    </x-group>

                </x-group>

            </x-stack>

            <x-grid class="w-full gap-3 md:grid-cols-2 md:gap-6">
                <x-input.text
                    label="Ruang Ujian"
                    placeholder="Ruang Ujian"
                    required
                    x-model="postData.room"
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
        model="editPesertaModal"
        title="Edit Kelas Peserta"
        titleClass="bg-info-100"
        x-on:submit.prevent="() => {
            $wire.updatePeserta(selectedPeserta)
            close()
        }"
    >
        <x-grid class="w-full gap-3 md:grid-cols-2 md:gap-6">
            <x-input.text
                label="Nama Lengkap"
                x-model="selectedPeserta.nama_lengkap"
                disabled
                required
            />
            <x-input.text
                label="Nomor Ujian"
                x-model="selectedPeserta.nomor_ujian"
                disabled
                required
            />
            <x-input.text
                label="Pilihan 1"
                x-model="selectedPeserta.pilihan_1"
                required
                disabled
            />
            <x-input.text
                label="Pilihan 2"
                x-model="selectedPeserta.pilihan_2"
                required
                disabled
            />
            <x-input.text
                label="Pilihan 3"
                x-model="selectedPeserta.pilihan_3"
                required
                disabled
            />
            <x-input.text
                label="Pilihan 4"
                x-model="selectedPeserta.pilihan_4"
                required
                disabled
            />
            <x-select
                label="Kelas"
                x-model="selectedPeserta.kelas"
                required
                :data="$classes"
            />
            <x-input.text
                label="Nilai"
                x-model="selectedPeserta.nilai"
                required
            />
            <x-select
                label="Status Ujian"
                x-model="selectedPeserta.status_ujian"
                required
                :data="$status_ujian"
            />
            <x-select
                label="Program Studi yang Dilulusi"
                x-model="selectedPeserta.program_studi"
                :data="Options::studyProgramWithQuota()"
            />
        </x-grid>
    </x-modal.form>

    <x-modal.delete
        title="Hapus Kelas?"
        submitButtonModel="accepted"
        model="removeKelasModal"
        description="Kelas yang dihapus tidak dapat dipulihkan kembali dan seluruh peserta di dalamnya tidak akan memiliki kelas."
        x-data="{
            id: '{{ $class['id'] }}',
        }"
        x-on:submit.prevent="() => {
            $wire.delete(id)
            navigate('{{ route('admin.selections.classes') }}')
        }"
    >
        <x-input.checkbox
            x-model="accepted"
            label="Konfirmasi Penghapusan Kelas"
        />
    </x-modal.delete>

</x-user.admin>
