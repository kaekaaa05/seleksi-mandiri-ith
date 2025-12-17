@php
    $posts = [
        // [
        //     'title' => 'Pengumuman Hasil Seleksi Mandiri ITH 2024',
        //     'published_date' => '23 Maret 2024',
        //     'image' => Reference::image('registrasi_ulang.svg'),
        // ],
        // [
        //     'title' => 'Pengumuman Hasil Seleksi Mandiri ITH 2024',
        //     'published_date' => '23 Maret 2024',
        //     'image' => Reference::image('registrasi_ulang.svg'),
        // ],
        // [
        //     'title' => 'Pengumuman Hasil Seleksi Mandiri ITH 2024',
        //     'published_date' => '23 Maret 2024',
        //     'image' => Reference::image('registrasi_ulang.svg'),
        // ],
        // [
        //     'title' => 'Pengumuman Hasil Seleksi Mandiri ITH 2024',
        //     'published_date' => '23 Maret 2024',
        //     'image' => Reference::image('registrasi_ulang.svg'),
        // ],
        // [
        //     'title' => 'Pengumuman Hasil Seleksi Mandiri ITH 2024',
        //     'published_date' => '23 Maret 2024',
        //     'image' => Reference::image('registrasi_ulang.svg'),
        // ],
        // [
        //     'title' => 'Pengumuman Hasil Seleksi Mandiri ITH 2024',
        //     'published_date' => '23 Maret 2024',
        //     'image' => Reference::image('registrasi_ulang.svg'),
        // ],
        // [
        //     'title' => 'Pengumuman Hasil Seleksi Mandiri ITH 2024',
        //     'published_date' => '23 Maret 2024',
        //     'image' => Reference::image('registrasi_ulang.svg'),
        // ],
        // [
        //     'title' => 'Pengumuman Hasil Seleksi Mandiri ITH 2024',
        //     'published_date' => '23 Maret 2024',
        //     'image' => Reference::image('registrasi_ulang.svg'),
        // ],
    ];
@endphp

<x-guest-layout x-data="{
    regNumber: '',
}">

    <x-stack class="items-center justify-center w-full pt-20 overflow-hidden md:pt-40">


        <x-stack class="w-full max-w-7xl px-4 md:px-12 gap-8 py-8 md:py-16 [&>div]:rounded-xl z-[1]">

            <x-stack class="gap-2">
                <span class="text-2xl font-bold md:text-4xl">
                    Hasil Seleksi
                </span>
                <p class="text-base-300">
                    Tempat Anda mendapatkan informasi berupa pemberitahuan hasil seleksi, informasi
                    penting tentang langkah selanjutnya, dan panduan mendetail untuk memulai
                    perjalanan akademik Anda.
                </p>

                @if ($isPassed == 1)
                    <x-page-label
                        text='Selamat! {{ $user->name }} ({{ $user->profile->reg_number }})'
                        class="bg-green-600 text-white-fix"
                    >
                        <span>Anda dinyatakan lulus seleksi PMB ITH 2024. Anda lulus pada program
                            studi
                            <b>{{ $user->profile->approvedStudyProgram->name }}</b> </span>
                    </x-page-label>
                @elseif($isPassed == 0)
                    <x-page-label
                        text='Peserta dengan nomor {{ $user->profile->reg_number }} atas nama {{ $user->name }} dinyatakan tidak lulus pada seleksi PMB ITH 2024'
                    >
                    </x-page-label>
                @endif
                <x-input.text
                    class="w-full p-4 border rounded-lg border-primary"
                    placeholder="Nomor Peserta"
                    x-model="regNumber"
                />
                <x-group class="items-center w-full gap-3">
                    <x-button
                        class="px-4 py-2 bg-primary hover:bg-accent-100 text-white-fix"
                        x-on:click="() => {
                            $wire.search(regNumber)
                        }"
                        wire:loading.attr='disabled'
                    >
                        Cari
                    </x-button>
                    <x-mini-loader wire:loading />
                </x-group>

            </x-stack>

            {{-- <x-box-wrapper class="w-full p-6 space-y-8 bg-secondary-100 md:p-10 lg:p-14">
                <x-grid class="gap-8 sm:grid-cols-2">

                    @if (count($posts) > 0)
                        @foreach ($posts as $post)
                            <x-box-wrapper
                                class="p-2 border shadow-none border-primary bg-base-100 md:rounded-xl"
                            >
                                <x-image
                                    src="{{ $post['image'] }}"
                                    class="w-full rounded-lg md:rounded-xl"
                                />
                                <x-stack class="w-full gap-4 p-4">
                                    <a
                                        class="text-2xl font-bold text-primary md:text-3xl hover:text-accent-100">
                                        {{ $post['title'] }}
                                    </a>
                                    <span class="text-base-300">
                                        {{ $post['published_date'] }}
                                    </span>
                                </x-stack>
                            </x-box-wrapper>
                        @endforeach
                    @else
                        <x-group class="justify-center h-full col-span-2">
                            <x-stack
                                class="items-center justify-center w-full gap-6 sm:py-8 md:py-24"
                            >
                                <x-image
                                    src="{{ Reference::vector('empty_content.svg') }}"
                                    class="w-[50%] min-w-[12rem] max-w-[20rem] opacity-50"
                                />
                                <span class="text-lg text-base-300">
                                    Tidak terdapat hasil seleksi yang tersedia.
                                </span>
                            </x-stack>
                        </x-group>
                    @endif
                </x-grid>
            </x-box-wrapper> --}}

        </x-stack>

        <x-box class="w-full relative z-[0] min-[2160px]:hidden pt-48">
            <x-image
                class="object-fit w-fit absolute left-1/2 right-1/2 transform -translate-x-1/2 -bottom-[20rem]"
                src="{{ Reference::vector('graduating_person.svg') }}"
                loading="vector"
            />
        </x-box>

    </x-stack>

</x-guest-layout>
