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

            <x-stack class="gap-2">
                <span class="text-2xl font-bold md:text-4xl">
                    Program Studi
                </span>
                <p class="text-base-300">
                    Telusuri seluruh program studi yang ada di ITH untuk mengasah kemampuan dan
                    keterampilan masa depan.
                </p>
            </x-stack>

            <x-group class="w-full items-stretch justify-center lg:w-[calc(100%+3rem)] lg:-mx-6">
                @foreach ($prodi as $key => $item)
                    <x-flex class="p-6 basis-full md:basis-1/2 lg:basis-1/3">
                        <x-box-wrapper
                            class="flex-1 overflow-hidden lg:rounded-xl transition-transform md:hover:scale-105 cursor-pointer group"
                            x-on:click="navigate('{{ route('common.program-studi.detail', $item['id']) }}')"
                            x-data="{ focus: false }"
                            x-on:mouseover="focus = true"
                            x-on:mouseleave="focus = false"
                            x-on:blur="focus = false"
                            tabindex="0"
                        >
                            <x-stack class="items-stretch justify-end h-full text-xl md:text-2xl">
                                <x-image
                                    src="{{ Reference::image($item['image']) }}"
                                    class="flex-1 object-cover w-full h-full"
                                />
                                <x-group class="w-full min-h-12">
                                    <span class="p-5 font-bold group-hover:text-accent">
                                        {{ $item['name'] }}
                                    </span>
                                    <i
                                        class="ph-bold ph-caret-right text-primary text-xl will-change-transform ms-5"
                                        x-show="focus"
                                        x-transition:enter="transition duration-300"
                                        x-transition:enter-start="opacity-0 transform -translate-x-8"
                                        x-transition:enter-end="opacity-100 transform translate-x-0"
                                        x-transition:leave="transition duration-300"
                                        x-transition:leave-start="opacity-100 transform translate-x-0"
                                        x-transition:leave-end="opacity-0 transform -translate-x-4"
                                    ></i>
                                </x-group>
                            </x-stack>
                        </x-box-wrapper>
                    </x-flex>
                @endforeach
            </x-group>

        </x-stack>

    </x-stack>

</x-guest-layout>
