<x-user.participant-sm :user="$user">


    {{-- <x-stack class="gap-4 panel-root">

        <x-stack class="w-full gap-y-3">

            <x-page-title text="Pembayaran UKT" />

                <x-group
                    class="p-2 space-x-1 rounded-md bg-warning-100 text-warning-400 max-md:text-sm"
                >
                    <i class="text-xl ph ph-warning-circle max-md:hidden"></i>
                    <span>Silahkan lengkapi data pada menu Pembayaran UKT untuk mendapatkan jumlah
                        UKT
                        Anda.</span>
                </x-group>
        </x-stack>

        <x-grid class="w-full gap-4 md:grid-cols-2">
            <x-box-wrapper class="section-box">
                <x-stack class="items-center w-full">
                    <span class="w-full text-2xl font-semibold text-start text-primary">Foto Camaba</span>
                    <div class="my-8 overflow-hidden rounded-full bg-accent-100">
                        @isset($user->profile->profile_picture)
                            <x-image
                                src="{{ Reference::image($user->profile->profile_picture) }}"
                                class="object-cover size-56"
                            />
                        @else
                            <i class="text-[12rem] ph ph-user text-white-fix"></i>
                        @endisset
                    </div>
                </x-stack>
            </x-box-wrapper>

            <x-box-wrapper class="section-box">
                <x-stack class="w-full">
                    <x-group class="justify-between w-full">
                        <span class="text-2xl font-semibold text-primary">
                            Data Diri Camaba
                        </span>
                        <x-button
                            x-on:click="() => { window.location.href='{{ route('participant.ru.payment') }}' }"
                            class="px-0 font-normal bg-transparent h-fit text-primary "
                        >
                            Selengkapnya >
                        </x-button>
                    </x-group>

                    <div class="w-full py-4 space-y-5 text-black">
                        <x-record label="NISN">
                            H071211064
                        </x-record>
                        <x-record label="Kode Peserta">
                            H071211064
                        </x-record>
                        <x-record label="Nama Lengkap">
                            Muhammad Hamzah Abdul Malik
                        </x-record>
                        <x-record label="NIK">
                            3515082007002003
                        </x-record>
                        <x-record label="Nomor Telefon">
                            08132456789
                        </x-record>
                        <x-record label="Email">
                            hamzahabdmalik@gmail.com
                        </x-record>
                        <x-record label="Program Studi">
                            Sistem Informasi
                        </x-record>
                    </div>
                </x-stack>
            </x-box-wrapper>
        </x-grid>
    </x-stack> --}}
    <x-stack class="panel-root">

        <x-group class="justify-between w-full">

            <x-page-title text="Beranda" />

            @if (isset($user->classes))
            {{-- UJIAN Mandiri --}}
                <x-group class="gap-x-2 w-fit">
                    @if(isset($user->classes))
                    <x-button
                        x-on:click="$wire.generateExamCard()"
                        class="bg-transparent border border-primary gap-x-2 group hover:bg-primary"
                    >
                        <x-mini-loader wire:loading />
                        <span class="text-primary group-hover:text-white-fix">Unduh Kartu
                            Ujian</span>
                        <i class="ph ph-printer text-primary group-hover:text-white-fix"></i>
                    </x-button>
                    @endif
                    @if($user->classes->status == 'pass')
                    <x-page-label
                        class="w-fit bg-success-300 text-black/60"
                        text="Lulus"
                    />
                    @endif
                </x-group>
            @else
            {{-- UTBK (tanpa ujian) --}}
                @if($user->profile->approved_study_program_id == null)
                <x-page-label
                    class="w-fit"
                    text="Cek secara berkala terkait pengumuman hasil!"
                />
                @else
                <x-page-label
                    class="w-fit bg-success-300 text-black/60"
                    text="Lulus!"
                />
                @endif
            @endif

        </x-group>
        @if(isset($user->examPayments) && $user->examPayments->wave != 1)
        <x-page-label
            text="Untuk peserta Jalur Mandiri Seleksi Jalur Prestasi Olahraga, Seni, dan Keilmuan (POSK), Seleksi Nilai UTBK Nasional dan Jalur Hafidz. Silahkan melengkapi data pada menu Sertifikat dan Wawancara"
        />
        @endif
        @if(isset($user->registrationDocuments) && !$user->registrationDocuments->is_verified && $user->registrationDocuments->feedback)
        <x-page-label
            text="DOKUMEN DITOLAK!"
        >
        Catatan: {{ $user->registrationDocuments->feedback }}
        </x-page-label>
        @endif
        @if(isset($user->examPayments) && $user->examPayments->wave == 3 && $isExam)
        <x-page-label
            text="Silahkan menunggu terkait informasi kelas ujian yang akan diikuti"
        >
        </x-page-label>
        @endif
        <x-grid class="w-full grid-cols-1 gap-4 lg:grid-cols-2">

            <x-box-wrapper class="section-box">

                <x-stack class="w-full">

                    <x-group
                        class="w-full"
                        justify="between"
                    >
                        <span class="text-2xl font-semibold text-primary">Foto Peserta</span>
                        <x-button
                            x-on:click="uploadModal = true"
                            class="hidden p-0 bg-transparent hover:bg-transparent max-md:m-5"
                        >
                            <i class="text-3xl text-orange-300 ph ph-pencil-simple md:text-4xl"></i>
                        </x-button>
                    </x-group>

                    <div class="mx-auto my-8 overflow-hidden rounded-full bg-accent-100">
                        @isset($user->profile->profile_picture)
                            <x-image
                                src="{{ Reference::image($user->profile->profile_picture) }}"
                                class="object-cover size-56"
                            />
                        @else
                            <i class="text-[12rem] ph ph-user text-white-fix"></i>
                        @endisset
                    </div>

                </x-stack>
            </x-box-wrapper>

            <x-stack class="w-full gap-y-5">

                <x-box-wrapper class="section-box">

                    <x-stack class="panel-root">

                        <x-group class="justify-between w-full">
                            <span class="text-2xl font-semibold text-primary">Data Diri
                                Camaba</span>
                            <x-button
                                x-on:click="() => { window.location.href='{{ route('participant.sm.payment') }}' }"
                                class="hidden px-0 bg-transparent hover:bg-transparent max-md:m-5"
                            >
                                <i
                                    class="text-3xl text-orange-300 ph ph-pencil-simple md:text-4xl"></i>
                            </x-button>
                        </x-group>

                        <div class="w-full space-y-5 text-black">
                            <x-record label="NISN">
                                {{ $user->profile->national_std_iden_number ?? '-' }}
                            </x-record>
                            <x-record label="Nomor Peserta">
                                {{ $user->profile->reg_number ?? '-' }}
                            </x-record>
                            <x-record label="Nama Lengkap">
                                {{ $user->name ?? '-' }}
                            </x-record>
                            <x-record label="Email">
                                {{ $user->email ?? '-' }}
                            </x-record>
                            <x-record label="NIK">
                                {{ $user->profile->id_number ?? '-' }}
                            </x-record>
                            <x-record label="Nomor Telefon">
                                {{ $user->contact->phone_number ?? '-' }}
                            </x-record>
                            <x-record label="Pilihan 1">
                                {{ $user->profile->studyProgram1->name ?? '-' }}
                            </x-record>
                            <x-record label="Pilihan 2">
                                {{ $user->profile->studyProgram2->name ?? '-' }}
                            </x-record>
                             <x-record label="Pilihan 3">
                                {{ $user->profile->studyProgram3->name ?? '-' }}
                            </x-record>
                            <x-record label="Pilihan 4">
                                {{ $user->profile->studyProgram4->name ?? '-' }}
                            </x-record>
                            @if($user->profile->approved_study_program_id != null && !isset($user->classes))
                            <x-record label="Lulus Pada">
                                <b class="text-success" > 
                                    {{ $user->profile->approvedStudyProgram->name ?? '-' }}
                                </b>
                            </x-record>
                            @endif
                        </div>
                    </x-stack>
                </x-box-wrapper>

                @if (isset($user->classes))
                    <x-box-wrapper class="section-box">
                        <x-stack class="panel-root">
                            <x-group class="justify-between w-full">
                                <span class="text-2xl font-semibold text-primary">Detail
                                    Ujian</span>
                            </x-group>

                            <x-stack class="w-full py-3 space-y-5 text-black">

                                <x-record label="Ruang Kelas">
                                    {{ $user->classes ? $user->classes->classes->exam_room : '-' }}
                                </x-record>
                                <x-record label="Tanggal Ujian">
                                    {{ $user->classes ? $user->classes->classes->date->format('d M Y') : '-' }}
                                </x-record>
                                <x-record label="Waktu Ujian">
                                    {{ $user->classes ? $user->classes->classes->start_time->format('H') : '-' }}:{{ $user->classes ? $user->classes->classes->start_time->format('i') : '-' }}
                                    -
                                    {{ $user->classes ? $user->classes->classes->end_time->format('H') : '-' }}:{{ $user->classes ? $user->classes->classes->end_time->format('i') : '-' }}
                                </x-record>
                                <x-record label="Nilai Ujian">
                                    <b>
                                        {{ $user->classes ? $user->classes->grade ?? '0' : '-' }}
                                    </b>
                                </x-record>
                                @if(isset($user->profile->approved_study_program_id))
                                <x-record label="Lulus Pada Prodi">
                                    <b>
                                        {{ $user->profile->approvedStudyProgram->name }}
                                    </b>
                                </x-record>
                                @endif
                            </x-stack>
                        </x-stack>
                    </x-box-wrapper>
                @endif

            </x-stack>
        </x-grid>

        @if (isset($user->classes))
            <x-box-wrapper class="w-full">
                <x-stack class="p-5 gap-y-3">
                    <span class="text-2xl font-semibold text-primary">Tata Tertib Ujian</span>
                    <ol class="px-10 py-2 list-decimal">
                        <li>Peserta wajib hadir paling lambat 30 (tiga puluh) menit sebelum waktu
                            ujian
                            dimulai,untuk proses registrasi
                            dan pemeriksaan kelengkapan dokumen persyaratan peserta.
                        </li>
                        <li>Peserta yang datang saat ujian telah dimulai, tidak diperkenankan untuk
                            mengikuti ujian, dan dianggap
                            gugur.
                        </li>
                        <li>Peserta wajib berpakaian sopan dan rapi, dengan ketentuan:
                            <div class="px-5">
                                <ol style="list-style-type:lower-alpha">
                                    <li>Kartu Tanda Penduduk( KTP) atau fotocopy salinan keluarga.
                                    </li>
                                    <li>Kartu Ujian SM-UTBK ITH Tahun 2025 yang telah dicetak 2
                                        rangkap(kertas A4) melalui
                                        laman https://admission.ith.ac.id/.
                                    </li>
                                    <li>Pensil kayu (bukan pensil mekanik)</li>
                                </ol>
                            </div>
                        </li>
                        <li>Peserta wajib berpakaian sopan dan rapi, dengan ketentuan:
                            <div class="px-5">
                                <ol style="list-style-type:lower-alpha">
                                    <li>Pria: baju kemeja putih polos berkerah, celana panjang
                                        berbahan
                                        kain
                                        warna hitam polos, dan tidak diperkenankan menggunakan
                                        sandal/sepatu sandal.
                                    </li>
                                    <li>Wanita: baju kemeja putih polos berkerah, celana panjang/rok
                                        berbahan kain
                                        warna hitam polos, kerudung warna hitam polos (bagi yang
                                        berhijab) dan
                                        tidak diperkenankan menggunakan sepatu/sepatu sandal.
                                    </li>
                                    <li>Pensil kayu (bukan pensil mekanik).</li>
                                </ol>
                            </div>
                        </li>
                        <li>
                            Peserta wajib melakukan penitipan barang secara mandiri di tempat
                            penitipan
                            yang disiapkan.
                        </li>
                        <li>
                            Dilarang membawa buku-buku dan catatana lainnya, jam tangan, perhiasan,
                            kalkulator, peralatan elektronik
                            seperti laptop, tablet, flashdisk, telepon seluler atau alat komunikasi
                            lainnya, serta kamera dalam bentuk apapun.
                        </li>
                        <li>
                            Peserta wajib mendengarkan arah pengarahan panitia sebelum pelaksanaan
                            ujian
                            dimulai.
                        </li>
                        <li>
                            Solusi ujian meliputi : Tes Potensial Skolastik, Tes Penlaran
                            Matematika,
                            Tes Literasi, Tes Saintek (fisika, biologi,kimia).
                        </li>
                    </ol>
                </x-stack>
            </x-box-wrapper>
        @endif

    </x-stack>

</x-user.participant-sm>
