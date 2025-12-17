<x-user.participant-ru>
    
    <x-stack class="panel-root">

        <x-page-title text="Pembayaran UKT" />

            {{-- <x-page-label
                text="Batas waktu untuk melengkapi data dan pembayaran UKT awal adalah
                        28 Januari  2024."
            >
            </x-page-label> --}}

            <x-page-label
                text="Periksa kelengkapan data dengan baik. Seluruh data yang ada
                        didapatkan dari daftar mahasiswa yang lulus SNBP dan SNBT di ITH. Jika terdapat kesalahan data
                        silahkan hubungi Operator atau Admin."
            >
            </x-page-label>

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

        <x-box-wrapper class="section-box">
            <x-stack class="w-full gap-y-2">
                <x-stack class="w-full space-y-2">
                    <span class="text-2xl font-semibold text-primary md:text-3xl">
                        Kelengkapan Data
                    </span>
                    <span class="font-normal text-gray-400">
                        Lengkapi data terlebih dahulu untuk
                        mendapatkan nominal UKT yang dibayarkan.
                    </span>
                    <div class="h-[1px] w-full bg-gray-400"></div>
                </x-stack>

                <span class="text-2xl font-semibold text-primary">
                    Profil Camaba
                </span>

                <x-grid class="w-full gap-3 md:gap-5 md:grid-cols-2">
                    <x-record
                        label="Nomor Induk Kependudukan (NIK)"
                        degraded
                    >
                        {{ $user->profile->id_number }}
                    </x-record>
                    <x-record
                        label="Nama Lengkap"
                        degraded
                    >
                        {{ $user->name }}
                    </x-record>
                    <x-record
                        label="Tempat Lahir"
                        degraded
                    >
                        {{ $user->profile->place_of_birth }}
                    </x-record>
                    <x-record
                        label="Tanggal Lahir"
                        degraded
                    >
                        {{ $user->profile->getDateOfBirthFormatted() }}
                    </x-record>
                    <x-record
                        label="Jenis Kelamin"
                        degraded
                    >
                        {{ $user->profile->getGenderCustom() }}
                    </x-record>
                    <x-record
                        label="Tanda Pengenal"
                        degraded
                    >
                        {{ $user->profile->idenCard->name }}
                    </x-record>
                    <x-record
                        label="Agama"
                        degraded
                    >
                        {{ $user->profile->religion }}
                    </x-record>
                    <x-record
                        label="Program Studi"
                        degraded
                    >
                        {{ $user->profile->studyProgram1->name }}
                    </x-record>
                    <x-record
                        label="Jalur Masuk"
                        degraded
                    >
                        {{ $user->profile->typeOfRegistration->name }}
                    </x-record>
                    <x-record
                        label="Nomor Registrasi"
                        degraded
                    >
                        {{ $user->profile->reg_number }}
                    </x-record>
                    <x-record
                        label="Sekolah Asal"
                        degraded
                    >
                        {{ $user->profile->school_origin }}
                    </x-record>
                    <x-record
                        label="Nomor Induk Siswa Nasional(NISN)"
                        degraded
                    >
                        {{ $user->profile->national_std_iden_number }}
                    </x-record>
                    <x-record
                        label="Nomor Kartu Indonesia Pintar"
                        degraded
                    >
                        {{ $user->profile->kip_code }}
                    </x-record>
                    <x-record
                        label="Status Kartu Indonesia Pintar"
                        degraded
                    >
                        {{ $user->profile->kipStatus() }}
                    </x-record>
                </x-grid>
            </x-stack>

            <x-group
                class="justify-end my-6 max-md:justify-center"
            >
                <x-button x-on:click="navigate('{{ route('participant.ru.payment.contact') }}')">
                    Selanjutnya
                </x-button>
            </x-group>

        </x-box-wrapper>

    </x-stack>

</x-user.participant-ru>
