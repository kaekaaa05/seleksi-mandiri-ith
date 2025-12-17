<x-guest-layout>

    <x-stack class="items-center justify-center w-full pt-20 overflow-hidden md:pt-40">

        <x-stack class="w-full max-w-7xl px-4 md:px-12 gap-6 py-8 md:py-16 [&>div]:rounded-xl z-[1]">

            <x-stack class="gap-2 mb-6">
                <h1 class="text-2xl font-bold md:text-4xl">
                    Kegiatan dan Berita
                </h1>
                <span class="text-base-300">
                    Dapatkan informasi terbaru seputar pendaftaran, seleksi, dan acara-acara lainnya
                    yang ada di ITH.
                </span>
            </x-stack>

            <x-box-wrapper class="w-full p-6 space-y-8 bg-secondary-100 md:p-10 lg:p-14">
                <x-grid class="gap-8 sm:grid-cols-2">

                    @if (count($posts) > 0)
                    @foreach ($posts as $post)
                    <x-box-wrapper
                        class="p-2 border shadow-none border-primary bg-base-100 md:rounded-xl">
                        <x-image
                            src="{{ Reference::storage($post['image']) }}"
                            class="w-full rounded-lg md:rounded-xl" />
                        <x-stack class="w-full gap-4 p-4">
                            <a
                                class="text-2xl font-bold text-primary md:text-3xl hover:text-accent-100"
                                href="{{ route('common.event-dan-berita.detail', $post['id']) }}">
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
                            class="items-center justify-center w-full gap-6 sm:py-8 md:py-24">
                            <x-image
                                src="{{ Reference::vector('empty_content.svg') }}"
                                class="w-[50%] min-w-[12rem] max-w-[20rem] opacity-50" />
                            <span class="text-lg text-base-300">
                                Tidak terdapat informasi seputar kegiatan dan berita yang
                                tersedia.
                            </span>
                        </x-stack>
                    </x-group>
                    @endif
                </x-grid>
            </x-box-wrapper>

            <x-group class="w-full py-8">
                <x-landing.more />
            </x-group>

        </x-stack>

        <x-box class="w-full relative z-[0] min-[2160px]:hidden pt-48">
            <x-image
                class="object-fit w-fit absolute left-1/2 right-1/2 transform -translate-x-1/2 -bottom-[14rem]"
                src="{{ Reference::vector('people_with_calendar.svg') }}"
                loading="vector" />
        </x-box>

    </x-stack>

</x-guest-layout>
