<x-guest-layout>
    <x-stack class="items-center justify-center w-full pt-20 overflow-hidden md:pt-40">

        <div class="w-full relative z-[0]">
            <div class="absolute top-0 w-full">
                <div class="relative w-full">

                    <x-image
                        src="{{ Reference::vector('graduation_cap.svg') }}"
                        class="absolute -left-[10%] md:left-[20%] -top-[5rem] w-fit"
                    />

                    <x-image
                        src="{{ Reference::vector('graduation_cap.svg') }}"
                        class="absolute -left-[5rem] top-[15rem] rotate-[90deg] md:rotate-[15deg] w-fit"
                    />

                    <x-image
                        src="{{ Reference::vector('graduation_cap.svg') }}"
                        class="absolute max-lg:hidden right-[0rem] top-[15rem] rotate-[30deg] w-fit"
                    />

                    <x-image
                        src="{{ Reference::vector('graduation_cap.svg') }}"
                        class="absolute max-lg:hidden right-[10rem] -top-[8rem] rotate-[45deg] w-fit"
                    />

                </div>
            </div>
        </div>

        {{-- Program Studi --}}
        <x-stack class="w-full max-w-7xl py-12 md:py-16 px-4 md:px-12 gap-y-8 md:gap-y-12 z-[1]">

            <x-box-wrapper class="w-full border rounded-lg md:rounded-xl border-info-100">
                <div class="p-8 md:p-12 basis-full md:basis-1/2 lg:basis-1/3">
                    <x-stack class="justify-end h-full space-y-5">
                        <x-image
                            class="object-cover w-full rounded-lg"
                            src="{{ Reference::image($prodi['image']) }}"
                        />
                        <span class="text-lg font-bold text-primary md:text-3xl">
                            {{ $prodi['name'] }}
                        </span>
                        <span>
                            {{ $prodi['description'] }}
                        </span>
                        @if (count($prodi['alumnus']) > 0)
                            <span class="font-bold">
                                Profil Lulusan
                            </span>
                            <span class="ps-5">
                                <ol class="list-decimal">
                                    @foreach ($prodi['alumnus'] as $alumnus)
                                        <li>
                                            {{ $alumnus }}
                                        </li>
                                    @endforeach
                                </ol>
                            </span>
                        @endif
                    </x-stack>
                </div>
            </x-box-wrapper>
        </x-stack>

    </x-stack>

</x-guest-layout>
