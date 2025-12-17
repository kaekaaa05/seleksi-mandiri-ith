<x-user.participant-sm :user="$user"
x-data="{
    data: {
        id_number: '{{ $id_number }}',
        name: text('{{$this->safe($name, false)}}'),
        place_of_birth: text('{{ $this->safe($place_of_birth, false) }}'),
        date_of_birth: '{{ $date_of_birth }}',
        gender: '{{ $gender }}',
        type_of_registration_id: '{{ $type_of_registration_id }}',
        religion: '{{ $religion }}',
        kip_status: '{{ $kip_status }}',
        kip_code: '{{ $kip_code }}',
        school_origin: text('{{$this->safe($school_origin, false)}}'),
        national_std_iden_number: '{{ $national_std_iden_number }}',
        study_program_id_1: '{{ $study_program_id_1 }}',
        study_program_id_2: '{{ $study_program_id_2 }}',
        study_program_id_1: '{{ $study_program_id_3 }}',
        study_program_id_2: '{{ $study_program_id_4 }}',
        approved_study_program: '{{ $approved_study_program }}'
    }
}">

    <x-stack class="panel-root">

        <x-group class="justify-between w-full">
            <x-page-title text="Pembayaran UKT" />
            @if($user->classes)
            <x-page-label
                class="w-fit bg-success-300 text-black/60"
                text="{{ $user->classes ? ($user->classes->status == 'pass' ? 'Lulus' : 'Tidak Lulus' ) : 'Belum terdaftar di kelas manapun' }}"
            />
            @endif
        </x-group>

        <x-stack class="gap-y-2">

            {{-- <x-page-label
                text="Batas waktu untuk melengkapi data dan pembayaran UKT awal adalah
                    28 Januari  2024."
            >
            </x-page-label> --}}

            <x-page-label
                text="Periksa kelengkapan data dengan baik. Seluruh data yang ada
                    didapatkan dari daftar mahasiswa yang lulus SNBP dan SNBT di ITH. Jika terdapat kesalahan data
                    silahkan hubungi Operator atau Admin."
            />

            <x-page-label
                class="text-black bg-info-100"
                text="Persetujuan :"
            >

                <span class="px-10 text-black -indent-5">
                    <li>Sesuai dengan pasal undang undang nomor 12 tahun 2012 pasal 13 definisi
                        mahasiswa adalah Mahasiswa sebagai anggota Sivitas Akademika diposisikan
                        sebagai insan dewasa yang memiliki kesadaran sendiri dalam mengembangkan
                        potensi diri di Perguruan Tinggi untuk menjadi intelektual, ilmuwan,
                        praktisi, dan/atau profesional.
                    </li>
                    <li>
                        Berdasarkan definisi diatas anda selaku mahasiswa dan orang dewasa dituntut
                        memberikan informasi yang sesuai dengan fakta atau kenyataan yang
                        sebenarnya.
                    </li>
                    <li>
                        Informasi yang anda berikan akan diberikan kepada pemerintah negara kesatuan
                        republik indonesia untuk digunakan sebagaimana mestinya.
                    </li>
                </span>

            </x-page-label>
        </x-stack>

        <x-box-wrapper class="section-box">
            <x-stack class="w-full gap-y-4">

                <span class="text-3xl font-semibold text-primary">Kelengkapan Data</span>
                <span class="font-normal text-gray-400">Lengkapi data terlebih dahulu untuk
                    mendapatkan nominal UKT yang dibayarkan.</span>
                <div class="h-[1px] w-full bg-gray-400"></div>
                <span class="text-2xl font-semibold text-primary">
                    Profil Peserta
                </span>

                <x-grid class="w-full gap-3 md:grid-cols-2 md:gap-6 place-items-end">

                    <x-input.text
                        label="Nomor Induk Kependudukan (NIK)"
                        required
                        x-model="data.id_number"
                    >
                    </x-input.text>
                    <x-input.text
                        label="Nama Lengkap"
                        degraded
                        required
                        x-model="data.name"
                    >
                    </x-input.text>
                    <x-input.date
                        label="Tanggal Lahir"
                        degraded
                        required
                        x-model="data.date_of_birth"
                    >
                    </x-input.date>
                    <x-input.text
                        label="Tempat Lahir"
                        degraded
                        required
                        x-model="data.place_of_birth"
                    >
                    </x-input.text>

                    <x-select
                        label="Jalur Masuk"
                        degraded
                        disabled
                        x-model="data.type_of_registration_id"
                        :data="Options::typeOfRegistration()"
                    >
                    </x-select>
                    <x-select
                        label="Jenis Kelamin"
                        degraded
                        required
                        x-model='data.gender'
                        :data="Options::gender()"
                    >
                        </x-input.text>
                        <x-select
                            label="Status Kartu Indonesia Pintar"
                            degraded
                            required
                            x-model='data.kip_status'
                            :data="Options::kipStatus()"
                        >
                        </x-select>
                        <x-select
                            label="Agama"
                            degraded
                            required
                            x-model='data.religion'
                            :data="Options::religion()"
                        >
                        </x-select>

                        <x-input.text
                            label="Nomor Kartu Indonesia Pintar"
                            degraded
                            x-model='data.kip_code'
                        >
                        </x-input.text>
                        <x-input.text
                            label="Sekolah Asal"
                            degraded
                            required
                            x-model='data.school_origin'
                        >
                        </x-input.text>
                        <x-input.text
                            label="Nomor Induk Siswa Nasional"
                            degraded
                            required
                            x-model='data.national_std_iden_number'
                        >
                        </x-input.text>
                        <x-input.text
                            label="Program Studi Dilulusi"
                            degraded
                            disabled
                            x-model='data.approved_study_program'
                        >
                        </x-input.text>

                </x-grid>
            </x-stack>

            <x-group class="justify-end my-3 max-md:justify-center">
                {{-- <a href="{{ route('participant.ru.payment.contact') }}">
                        <x-button>Selanjutnya</x-button>
                    </a> --}}
                <x-button x-on:click="() => {
                    $wire.updateProfile(data)
                }">
                    Selanjutnya
                </x-button>
            </x-group>

        </x-box-wrapper>
    </x-stack>

</x-user.participant-sm>
