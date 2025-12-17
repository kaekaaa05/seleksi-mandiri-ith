<x-guest-layout>

    <x-stack class="w-full justify-center items-center pt-20 md:pt-40 overflow-hidden">

        <x-stack class="w-full max-w-7xl px-4 md:px-12 gap-6 py-8 md:py-16 [&>div]:rounded-xl z-[1]">

            <h1 class="font-bold text-2xl md:text-4xl">
                Galeri
            </h1>

            <x-box-wrapper class="w-full bg-secondary-100 p-6 md:p-10 lg:p-14 space-y-8">
                <x-image
                    class="object-cover w-full max-h-96 rounded-lg"
                    src="{{ $mainPicture ? Reference::storage($mainPicture->image) : ''}}"
                />
                <x-grid class="grid-cols-2 sm:grid-cols-3 gap-6">
                    @foreach($pictures as $picture)
                    <x-image
                        class="object-cover h-full w-full max-h-96 rounded-lg"
                        src="{{ Reference::storage($picture->image) }}"
                    />
                    @endforeach
                </x-grid>
            </x-box-wrapper>
        </x-stack>


        <x-box class="w-full relative z-[0] min-[2160px]:hidden pt-64">
            <x-image
                class="object-fit w-fit absolute left-1/2 right-1/2 transform -translate-x-1/2 -bottom-[8rem]"
                src="{{ Reference::vector('people_viewing_art.svg') }}"
                loading="vector"
            />
        </x-box>

    </x-stack>

</x-guest-layout>
