@php
    // Definisikan variabel yang digunakan di layout jika belum ada
    // Ini hanya contoh, pastikan $campusName didefinisikan di AppServiceProvider atau View Composer
    $campusName = $campusName ?? 'Institut Teknologi Bacharuddin Jusuf Habibie';
    $noHeader = $attributes->has('no-header') ?? false;
@endphp

{{--
    PENTING: Karena ini adalah Blade Layout Component (ditempatkan di folder 'layouts'),
    kita menggunakan @once dan struktur dasar HTML untuk memastikan file berfungsi
    sebagai layout utama dan dapat di-extend.
--}}

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full min-h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Admission ITH') }}</title>

    {{-- Asumsi Anda menggunakan Vite/Mix untuk memuat aset --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="h-full min-h-full antialiased">

    <main x-data="{
        drawer: false,
        navigate(url) {
            // Asumsi $wire.switchView adalah metode Livewire untuk navigasi
            @isset($wire)
                $wire.switchView(url)
            @else
                window.location.href = url
            @endisset
        },
        toggleDrawer() {
            this.drawer = !this.drawer
        },
    }">
        <x-stack
            {{ $attributes->merge([
                'class' => 'NPE-Body-root h-full min-h-full', // Hapus 'hidden' jika tidak diperlukan
                'id' => 'root',
            ]) }}
        >
            {{-- Bagian Header (Navbar) --}}
            @if (!$noHeader)
                <header
                    class="fixed top-0 z-50 w-full transition-colors duration-300 shadow-md bg-surface-100"
                    x-ref="commonNavbar"
                >
                    <x-stack class="w-full">
                        {{-- Navbar Atas (Logo dan Tombol) --}}
                        <x-group
                            class="items-center justify-between w-full h-20 px-4 text-black md:px-12 lg:px-24 md:h-24"
                        >
                            <x-group
                                class="gap-4 select-none hover:cursor-pointer"
                                x-on:click="navigate('{{ route('common.homepage') }}')"
                            >
                                {{-- Logo --}}
                                <img
                                    src="{{ Reference::getLogo() }}"
                                    class="w-12 h-12 md:w-16 md:h-16"
                                />
                                {{-- Teks Desktop --}}
                                <x-stack class="justify-center max-md:hidden">
                                    <span class="text-2xl font-bold md:text-3xl text-primary">
                                        Admission ITH
                                    </span>
                                    <x-stack class="text-[12px] [&>*]:leading-tight text-orange-100">
                                        <x-text>Portal Informasi Penerimaan Mahasiswa baru</x-text>
                                        <x-text>Institut Teknologi Bacharuddin Jusuf Habibie</x-text>
                                    </x-stack>
                                </x-stack>

                                {{-- Teks Mobile --}}
                                <x-group class="font-bold md:hidden text-primary">
                                    <span class="me-2">
                                        Admission ITH
                                    </span>
                                    <i class="text-lg ph-fill ph-student"></i>
                                </x-group>

                            </x-group>

                            {{-- Tombol Login dan Menu Mobile --}}
                            <x-group>
                                <x-button
                                    class="gap-2 px-2 font-light bg-transparent border max-md:hidden border-primary text-primary md:rounded-xl hover:bg-primary-200 hover:text-accent-100"
                                    x-on:click="navigate('{{ route('login') }}')"
                                >
                                    <span class="max-md:hidden">
                                        Login/Register
                                    </span>
                                    <span class="md:hidden">
                                        Login
                                    </span>
                                    <i class="text-2xl ph ph-sign-in"></i>
                                </x-button>

                                <x-button
                                    class="px-1 bg-transparent text-primary md:hidden"
                                    x-on:click="toggleDrawer()"
                                >
                                    <i
                                        class="text-2xl ph"
                                        x-bind:class="drawer ? 'ph-x' : 'ph-list'"
                                    ></i>
                                </x-button>
                            </x-group>
                        </x-group>

                        <x-divider class="opacity-0 md:opacity-30" />

                        {{-- Navbar Bawah (Menu Navigasi Desktop) --}}
                        <x-group
                            class="justify-between w-full h-0 min-h-full px-2 overflow-hidden md:px-12 lg:px-24 bg-secondary-100 md:min-h-14"
                        >
                            <x-navbar.menu label="Beranda" routeName="common.homepage" />
                            <x-navbar.menu label="Program Studi" routeName="common.program-studi" />
                            <x-navbar.menu label="Info Pendaftaran" routeName="common.info-pendaftaran" />
                            <x-navbar.menu label="Hasil Seleksi" routeName="common.hasil-seleksi" />
                            <x-navbar.menu label="FAQ" routeName="common.faq" />
                            <x-navbar.menu label="Event & Berita" routeName="common.event-dan-berita" />
                            <x-navbar.menu label="Galeri" routeName="common.galeri" />
                            <x-navbar.menu label="Kontak" routeName="common.kontak" />
                        </x-group>

                    </x-stack>
                </header>
            @endif

            {{-- Slot Konten Utama --}}
            <x-stack class="w-full h-full min-h-full">
                {{ $slot }}
            </x-stack>

            {{-- Bagian Footer --}}
            @if (!$noHeader)

                {{-- Drawer Menu Mobile --}}
                <x-overlay
                    class="fixed min-h-full bg-black/50 z-[10] md:hidden"
                    x-show="drawer"
                    x-on:click.self="drawer = false" {{-- Tutup saat klik di luar --}}
                >
                    <x-box class="relative w-full h-0 min-h-full">
                        <x-stack
                            class="w-[60%] h-full float-right bg-white overflow-y-auto scrollbar-hide"
                            x-show="drawer"
                            x-transition:enter="transition-transform duration-300"
                            x-transition:enter-start="transform translate-x-full"
                            x-transition:enter-end="transform translate-x-0"
                            x-transition:leave="transition-transform duration-300"
                            x-transition:leave-start="transform translate-x-0"
                            x-transition:leave-end="transform translate-x-full"
                        >
                            <x-stack class="w-full gap-6 px-4 py-24">
                                {{-- Tombol Login di Drawer --}}
                                <x-button
                                    class="w-full gap-2 py-3 font-light bg-transparent border border-primary text-primary md:rounded-xl hover:bg-primary-200 hover:text-accent-100"
                                    x-on:click="() => { navigate('{{ route('login') }}'); toggleDrawer(); }" {{-- Tambahkan toggleDrawer untuk menutup setelah klik --}}
                                >
                                    <span>
                                        Login/Register
                                    </span>
                                    <i class="text-2xl ph ph-sign-in"></i>
                                </x-button>

                                <x-divider class="opacity-30" />

                                {{-- Menu Navigasi Mobile --}}
                                <x-navbar.menu label="Beranda" routeName="common.homepage" x-on:click="toggleDrawer()" />
                                <x-navbar.menu label="Program Studi" routeName="common.program-studi" x-on:click="toggleDrawer()" />
                                <x-navbar.menu label="Info Pendaftaran" routeName="common.info-pendaftaran" x-on:click="toggleDrawer()" />
                                <x-navbar.menu label="Hasil Seleksi" routeName="common.hasil-seleksi" x-on:click="toggleDrawer()" />
                                <x-navbar.menu label="FAQ" routeName="common.faq" x-on:click="toggleDrawer()" />
                                <x-navbar.menu label="Event & Berita" routeName="common.event-dan-berita" x-on:click="toggleDrawer()" />
                                <x-navbar.menu label="Galeri" routeName="common.galeri" x-on:click="toggleDrawer()" />
                                <x-navbar.menu label="Kontak" routeName="common.kontak" x-on:click="toggleDrawer()" />

                            </x-stack>
                        </x-stack>
                    </x-box>
                </x-overlay>

                {{-- Footer Utama --}}
                <nav
                    id="NPE-footer"
                    style="box-shadow: 0 -4px 12px 4px rgba(0, 0, 0, 0.2);"
                    class="w-full z-[1] bg-base-100"
                >
                    <x-stack class="w-full z-[1] items-center">

                        <x-group class="gap-6 py-12 md:gap-8">
                            <x-image
                                src="{{ Reference::getLogo() }}"
                                class="w-16 h-16 md:w-20 md:h-20"
                            />
                            <x-stack class="font-bold md:space-2">
                                <span class="text-2xl text-primary md:text-4xl">Admission</span>
                                <span class="text-xl text-orange-100 md:text-2xl">
                                    {{ $campusName }}
                                </span>
                            </x-stack>
                        </x-group>

                        <x-stack class="items-center w-full py-8 md:py-12">
                            <x-grid
                                class="w-full gap-4 max-w-7xl max-md:mx-2 md:grid-cols-4 max-md:px-4"
                            >

                                <x-stack
                                    class="md:items-center md:text-center text-lg hover:[&>a]:text-accent-100"
                                >
                                    <h1 class="mb-4 text-xl font-bold">
                                        Tentang
                                    </h1>

                                    <a href="https://ith.ac.id/tentang-ith/profil">Tentang ITH</a>
                                    <a href="https://ith.ac.id/tentang-ith/Organisasi%20">Organisasi</a>
                                    <a href="https://ith.ac.id/akademik/Program-sarjana">Fakultas</a>
                                    <a href="https://ith.ac.id/akademik/Kalender-Akademik">Akademik</a>
                                </x-stack>

                                <x-stack
                                    class="md:items-center md:text-center text-lg hover:[&>a]:text-accent-100"
                                >
                                    <h1 class="mb-4 text-xl font-bold">
                                        Fasilitas
                                    </h1>

                                    <a href="https://ith.ac.id/Kehidupan-kampus/perpustakaan">Perpustakaan</a>
                                    <a href="https://ith.ac.id">Pusat Bahasa</a>
                                    <a href="https://ith.ac.id/akademik/Kalender-Akademik">Akademik</a>
                                </x-stack>

                                <x-stack
                                    class="md:items-center md:text-center text-lg hover:[&>a]:text-accent-100"
                                >
                                    <h1 class="mb-4 text-xl font-bold">
                                        Layanan
                                    </h1>

                                    <a href="https://ith.ac.id">Jurnal ITH</a>
                                    <a href="https://konik.id/">Proceeding</a>
                                    <a href="https://ith.ac.id">Citation Index</a>
                                    <a href="https://ith.ac.id">Research Output</a>
                                    <a href="https://ith.ac.id">Digital Library</a>
                                    <a href="https://ith.ac.id">Digital Learning</a>
                                    <a href="https://ith.ac.id">Webmail Students</a>
                                    <a href="https://ith.ac.id">Career Center</a>
                                    <a href="https://ith.ac.id">Direktori</a>
                                </x-stack>

                                <x-stack
                                    class="md:items-center md:text-center text-lg hover:[&>a]:text-accent-100"
                                >
                                    <h1 class="mb-4 text-xl font-bold">
                                        Informasi Umum
                                    </h1>

                                    <a href="https://admission.ith.ac.id/program-studi">Program Studi</a>
                                    <a href="https://ith.ac.id/akademik/Akreditasi-Program-Studi">Akreditasi</a>
                                    <a href="https://admission.ith.ac.id/event-dan-berita">Event & Berita</a>
                                    <a href="https://admission.ith.ac.id/faq">Tata Cara Pembayaran Virtual
                                        Account</a>
                                    <a href="https://admission.ith.ac.id/faq">Tata Cara Pembayaran</a>
                                    <a href="https://ith.ac.id">Biaya Pendidikan</a>
                                </x-stack>
                            </x-grid>
                        </x-stack>

                        <x-group
                            class="justify-between w-full px-4 py-6 md:px-8 bg-black-fix text-white-fix font-extralight"
                        >
                            <span>
                                Powered By
                                <a
                                    class="hover:text-accent hover:font-bold"
                                    href="https://ith.ac.id"
                                >
                                    ith.ac.id
                                </a>
                                All Rights Reserved
                            </span>
                        </x-group>
                    </x-stack>
                </nav>
            @endif
        </x-stack>

        <x-preloader />

        {{-- Mengambil styles dan scripts dari child view --}}
        @isset($styles)
            @push('styles')
                {{ $styles }}
            @endpush
        @endisset

        @isset($scripts)
            @push('scripts')
                {{ $scripts }}
            @endpush
        @endisset
    </main>

    @stack('scripts')
</body>
</html>
