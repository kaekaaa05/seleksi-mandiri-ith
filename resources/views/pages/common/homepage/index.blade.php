<x-guest-layout>

    {{-- Gambar Utama --}}
    <section class="relative h-screen min-h-[52rem] w-full">

        <x-overlay class="bg-primary/80" />

        <x-image
            src="{{ Reference::image('new_university.svg') }}"
            class="object-cover w-full h-full contrast-150"
        />

        <x-stack
            class="absolute top-0 items-center justify-center w-full h-full py-12 text-white-fix gap-y-40"
            x-data="{
                scroll: () => {
                    const selections = document.getElementById('pilih-jalur')
                    selections.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start',
                    })
                },
                startScroll: localStorage.getItem('scroll_to_registration') === 'true',
            }"
            x-init="() => {
                if (startScroll) {
                    scroll()
                    localStorage.removeItem('scroll_to_registration')
                }
            }"
        >

            @if (session()->has('error'))
                <x-page-label text="{{ session('error') }}"></x-page-label>
            @endif

            <x-stack class="items-center text-center lg:space-y-6">
                <span class="text-4xl lg:text-[64px] font-bold">
                    Penerimaan Mahasiswa Baru
                </span>
                <span class="text-2xl lg:text-[44px]">
                    Institut Teknologi Bacharuddin Jusuf Habibie
                </span>
            </x-stack>

            <x-flex class="justify-center">
                <x-button
                    class="gap-2 border border-white-fix hover:text-black-fix hover:bg-white-fix p-7 bg-white-fix/10 md:rounded-xl text-white-fix"
                    x-on:click="() => scroll()"
                >
                    <h1>Registrasi</h1>
                    <i class="text-2xl ph ph-arrow-down"></i>
                </x-button>
            </x-flex>
        </x-stack>

    </section>

    {{-- Pilih Jalur --}}
    <x-stack
        class="relative items-center w-full px-4 overflow-hidden text-center bg-surface-100 lg:px-0"
        id="pilih-jalur"
    >

        <x-box
            class="relative w-full max-w-4xl p-3 mt-8 transition-transform rounded-md md:rounded-xl bg-primary-100 text-white-fix hover:lg:scale-105"
        >
            <span
                class="absolute rounded-full opacity-75 size-3 md:size-6 animate-ping -top-1 -right-1 md:-top-2 md:-right-2 bg-warning-100"
            ></span>
            <span
                class="absolute rounded-full size-3 md:size-6 -top-1 -right-1 md:-top-2 md:-right-2 bg-warning-100"
            ></span>
            <x-group class="items-center w-full gap-3 select-none">
                <i class="text-2xl ph ph-info md:text-4xl"></i>
                <span class="flex-1 text-start md:text-lg">
                    <b>Admission ITH</b> merupakan platform Pendaftaran Ulang Calon Mahasiswa Baru
                    yang dinyatakan <b class="uppercase">Lulus</b> di Institut Teknologi BJ Habibie,
                    baik
                    melalui jalur SNBP, SNBT dan SM-UTBK. Seluruh tahapan <i>registrasi ulang</i>
                    dilakukan secara online melalui
                    website ini.
                </span>
            </x-group>
        </x-box>

        <span class="w-full my-8 text-3xl font-bold md:text-4xl md:my-16 text-primary">
            Pilih Jalur
        </span>

        {{-- Kartu --}}
        <x-group class="max-w-5xl h-full mb-20 z-[1] max-lg:mx-4">
            <x-grid class="md:grid-cols-2 h-full gap-12 min-h-[660px]">
                <x-landing.card
                    image="{{ Reference::image('seleksi_mandiri.svg') }}"
                    title="Seleksi Mandiri"
                    description="Jalur mandiri adalah salah satu metode penerimaan mahasiswa baru di perguruan tinggi yang tidak melalui jalur seleksi nasional seperti ujian masuk perguruan tinggi negeri"
                    :button="[
                        'text' => 'Daftar',
                        'route' => 'register',
                    ]"
                    :disabled="!$isRegularRegistrationPeriod"
                />

                <x-landing.card
                    image="{{ Reference::image('registrasi_ulang.svg') }}"
                    title="Registrasi Ulang Jalur Nasional"
                    description="Kepada mahasiswa yang lulus dengan jalur SNBP dan SNBT, silahkan melakukan registrasi ulang pada laman ini"
                    :button="[
                        'text' => 'Registrasi',
                        'route' => 'login',
                    ]"
                    :disabled="!$isNationalRegistrationPeriod"
                />
            </x-grid>
        </x-group>

        {{-- Vector Bangunan dibelakang kartu --}}
        <x-stack class="absolute bottom-0 items-center w-full">

            {{-- 2 Bangunan --}}
            <x-group class="justify-between w-full max-lg:justify-center">
                <x-image
                    src="{{ asset('vectors/building.svg') }}"
                    class="lg:w-[30%] object-cover max-w-2xl max-lg:w-full"
                />
                <x-image
                    src="{{ asset('vectors/building.svg') }}"
                    class="lg:w-[30%] object-cover max-w-2xl max-lg:hidden"
                />
            </x-group>

            {{-- Box berwarna --}}
            <x-box class="w-full bg-primary min-h-[12rem]" />
        </x-stack>
    </x-stack>

    {{-- Program Studi --}}
    <x-group class="relative justify-center w-full px-4 bg-secondary-100 md:px-12">

        <x-box class="w-full bg-primary min-h-[12rem] absolute top-0 z-[0]" />

        <x-box-wrapper class="w-full max-w-7xl z-[1] bg-surface-100 p-5 md:p-12 md:rounded-2xl">

            <section data-label="Program Studi">

                <x-stack class="w-full space-y-8">

                    <x-stack class="gap-2">
                        <h1 class="text-2xl font-bold md:text-4xl">
                            Program Studi
                        </h1>
                        <span>
                            Telusuri seluruh program studi yang ada
                            di ITH untuk mengasah kemampuan dan
                            keterampilan masa depan.
                        </span>
                    </x-stack>

                    <x-grid class="w-full gap-8 md:grid-cols-3 [&>*]:transition-transform">
                        <x-box-wrapper class="overflow-hidden md:rounded-xl md:hover:scale-105">
                            <x-stack class="text-xl md:text-2xl">
                                <x-image
                                    src="{{ Reference::image('prodi_matematika.svg') }}"
                                    class="w-full"
                                />
                                <span class="p-5 font-bold">
                                    Matematika
                                </span>
                            </x-stack>
                        </x-box-wrapper>
                        <x-box-wrapper class="overflow-hidden md:rounded-xl md:hover:scale-105">
                            <x-stack class="text-xl md:text-2xl">
                                <x-image
                                    src="{{ Reference::image('prodi_sistem_informasi.svg') }}"
                                    class="w-full"
                                />
                                <span class="p-5 font-bold">
                                    Sistem Informasi
                                </span>
                            </x-stack>
                        </x-box-wrapper>
                        <x-box-wrapper class="overflow-hidden md:rounded-xl md:hover:scale-105">
                            <x-stack class="text-xl md:text-2xl">
                                <x-image
                                    src="{{ Reference::image('prodi_sains_matematika.svg') }}"
                                    class="w-full"
                                />
                                <span class="p-5 font-bold">
                                    Sains Matematika
                                </span>
                            </x-stack>
                        </x-box-wrapper>
                    </x-grid>

                    <x-button
                        x-on:click="navigate('{{ route('common.program-studi') }}')"
                        class="w-full bg-transparent border border-primary text-primary hover:bg-primary-200 hover:text-accent-100 md:rounded-xl"
                    >
                        <span>
                            Selengkapnya
                        </span>
                        <i class="ph ph-caret-double-right"></i>
                    </x-button>

                </x-stack>

            </section>

            <x-divider class="my-10 opacity-60" />

            <section data-label="Galeri">
                <x-stack class="w-full pb-3 space-y-8 md:pb-0">
                    <h1 class="text-2xl font-bold md:text-4xl">
                        Galeri
                    </h1>

                    <x-grid class="w-full gap-4 md:grid-cols-2 ">
                        <x-image
                            src="{{ Reference::image('gallery/kampus 1.1.jpeg') }}"
                            class="object-cover w-full h-full rounded-lg"
                            loading="NPE_optimizedReference()"
                        />
                        <x-grid class="grid-cols-2 grid-rows-2 gap-4">
                            <x-image
                                src="{{ Reference::image('gallery/g-8.JPG') }}"
                                class="object-cover w-full h-full rounded-lg"
                            />
                            <x-image
                                src="{{ Reference::image('gallery/g-5.JPG') }}"
                                class="object-cover w-full h-full rounded-lg"
                            />
                            <x-image
                                src="{{ Reference::image('gallery/g-2.JPG') }}"
                                class="object-cover w-full h-full rounded-lg"
                            />
                            <x-image
                                src="{{ Reference::image('gallery/g-10.JPG') }}"
                                class="object-cover w-full h-full rounded-lg"
                            />
                        </x-grid>
                    </x-grid>

                    <x-button
                        x-on:click="navigate('{{ route('common.galeri') }}')"
                        class="w-full bg-transparent border border-primary text-primary hover:bg-primary-200 hover:text-accent-100 md:rounded-xl"
                    >
                        <span>
                            Selengkapnya
                        </span>
                        <i class="ph ph-caret-double-right"></i>
                    </x-button>

                </x-stack>
            </section>

        </x-box-wrapper>

    </x-group>

    {{-- Lini Masa Pendaftaran --}}
    <section class="w-full bg-secondary-100">
        <x-stack class="items-center mx-8 my-16 gap-y-12">

            <h1 class="text-4xl font-bold text-black-fix">
                Linimasa Pendaftaran
            </h1>

            <x-grid class="w-full max-w-6xl gap-8 md:grid-cols-2">

                <x-box-wrapper
                    class="w-full border-[0.12rem] px-16 py-8 bg-secondary-100 rounded-xl"
                >
                    <x-group class="justify-between w-full text-3xl lg:text-4xl sm:space-x-8">
                        <span class="font-semibold text-primary">
                            Jalur Nasional
                        </span>
                        <i class="text-6xl ph ph-graduation-cap text-accent-100 lg:text-8xl"></i>
                    </x-group>
                </x-box-wrapper>

                <x-box-wrapper
                    class="w-full border-[0.12rem] px-16 py-8 bg-secondary-100 rounded-xl"
                >
                    <x-group class="justify-between w-full text-3xl lg:text-4xl sm:space-x-8">
                        <span class="font-semibold text-primary">
                            Jalur Mandiri
                        </span>
                        <i class="text-6xl ph ph-note-pencil text-accent-100 lg:text-8xl"></i>
                    </x-group>
                </x-box-wrapper>

            </x-grid>

        </x-stack>

    </section>

    {{-- FAQ --}}
    <section class="flex items-center justify-center w-full">
        <x-stack class="w-full max-w-6xl px-8 my-16 gap-y-4">
            <h1 class="mb-6 text-2xl font-bold md:text-4xl">
                Frequently Asked Questions
            </h1>
            @php
                $faqs = [
                    [
                        'question' => 'Apakah ini website/laman resmi PMB ITH?',
                        'answer' =>
                            'Iya, admission.ith.ac.id adalah website resmi dari ITH yang digunakan untuk mendata calon - calon mahasiswa ITH',
                    ],
                    [
                        'question' => 'Kak, kenapa tidak bisa login? ',
                        'answer' =>
                            'Pastikan email sesuai dengan yang digunakan di SNBP dan Password mengikuti format YYYY/MM/DD',
                    ],
                    [
                        'question' => 'Kak, kenapa error setelah pengisian biodata orang tua?',
                        'answer' =>
                            'Pastikan data yang diinput pada saat SNBP sama dengan yang diinput di laman WEB , apabila masih error Silahkan logout, refresh WEB dan login kembali',
                    ],
                ];
            @endphp
            <x-accordion label="Bagaimana cara melakukan registrasi seleksi mandiri ITH?">
                Silahkan mengikuti panduan berikut: <a
                    href="{{ Reference::document('TATA CARA PENDAFTARAN SELEKSI MANDIRI ITH.pdf') }}"
                    style="color: blue !important; text-decoration: none !important;"
                    download
                >TATA CARA PENDAFTARAN SELEKSI MANDIRI ITH.pdf</a>
            </x-accordion>
            @foreach ($faqs as $faq)
                <x-accordion label="{{ $faq['question'] }}">
                    {{ $faq['answer'] }}
                </x-accordion>
            @endforeach
            <x-button
                x-on:click="navigate('{{ route('common.faq') }}')"
                class="justify-center w-full py-6 text-lg border shadow-md bg-surface-100 border-primary text-primary gap-x-3 rounded-xl hover:bg-primary hover:text-accent-100 md:text-xl"
            >
                <span>Selengkapnya</span>
                <i class="ph ph-caret-double-right"></i>
            </x-button>

        </x-stack>
    </section>


</x-guest-layout>
