<x-guest-layout>

    <x-stack class="items-center justify-center w-full pt-20 overflow-hidden md:pt-40">

        <x-stack class="w-full max-w-7xl px-4 md:px-12 gap-6 py-8 md:py-16 [&>div]:rounded-xl z-[1]">

            <x-stack class="gap-2 mb-6">
                <h1 class="text-2xl font-bold md:text-4xl">
                    Kontak
                </h1>
                <span class="text-base-300">
                    Isi form di bawah ini untuk mendapatkan informasi secara langsung mengenai
                    admission mahasiswa di ITH.
                </span>
            </x-stack>

            <x-grid class="w-full gap-8 md:grid-cols-12">
                <x-box-wrapper
                    class="relative p-8 bg-primary text-white-fix md:p-10 sm:rounded-xl md:rounded-2xl md:col-span-12"
                >
                    <x-stack
                        class="h-full font-bold justify-between text-lg max-md:gap-8 md:text-xl z-[1] "
                    >
                        <x-group class="gap-4">
                            <i class="text-5xl ph ph-map-pin"></i>
                            <x-group class="flex-1">
                                {{ $contact['address'] }}
                            </x-group>
                        </x-group>
                        <x-group class="gap-4">
                            <i class="text-5xl ph ph-envelope"></i>
                            <x-group class="flex-1">
                                {{ $contact['email'] }}
                            </x-group>
                        </x-group>
                        <x-group class="gap-4">
                            <i class="text-5xl ph ph-whatsapp-logo"></i>
                            <x-group class="flex-1">
                                {{ $contact['phone'] }}
                            </x-group>
                        </x-group>
                        <x-group class="gap-4">
                            <i class="text-5xl ph ph-instagram-logo"></i>
                            <x-group class="flex-1">
                                {{ $contact['instagram'] }}
                            </x-group>
                        </x-group>
                    </x-stack>

                    <x-image
                        src="{{ Reference::vector('information_people.svg') }}"
                        class="w-full absolute opacity-50 bottom-0 left-0 z-[0]"
                    />
                </x-box-wrapper>

            </x-grid>

        </x-stack>

        <x-box class="w-full relative z-[0] min-[2160px]:hidden pt-64">
            <x-image
                class="object-fit w-fit absolute left-1/2 right-1/2 transform -translate-x-1/2 -bottom-[6rem]"
                src="{{ Reference::vector('customer_services.svg') }}"
                loading="vector"
            />
        </x-box>

    </x-stack>

</x-guest-layout>
