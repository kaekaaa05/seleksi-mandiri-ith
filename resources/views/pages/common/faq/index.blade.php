<x-guest-layout>

    <x-stack class="w-full justify-center items-center pt-20 md:pt-40 overflow-hidden">

        <x-stack class="w-full max-w-7xl px-4 md:px-12 gap-6 py-8 md:py-16 [&>div]:rounded-xl z-[1]">

            <x-stack class="mb-6 gap-2">
                <h1 class="font-bold text-2xl md:text-4xl">
                    Frequently Asked Questions
                </h1>
                <span class="text-base-300">
                    Temukan jawaban atas pertanyaan yang sering diajukan oleh calon mahasiswa.
                </span>
            </x-stack>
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
            <x-accordion label="Bagaimana cara melakukan registrasi ulang jalur SNBP?">
                Silahkan mengikuti panduan berikut: <a
                    href="{{ Reference::document('TATA CARA MELAKUKAN REGISTRASI ULANG ITH (SNBP).pdf') }}"
                    style="color: blue !important; text-decoration: none !important;"
                    download
                >TATA CARA MELAKUKAN REGISTRASI ULANG ITH (SNBP).pdf</a>
            </x-accordion>

            <x-landing.more />

        </x-stack>


        <x-box class="w-full relative z-[0] min-[2160px]:hidden pt-48">
            <x-image
                class="object-fit w-fit absolute left-1/2 right-1/2 transform -translate-x-1/2 -bottom-[8rem]"
                src="{{ Reference::vector('people_talking_around.svg') }}"
                loading="vector"
            />
        </x-box>

    </x-stack>

</x-guest-layout>
