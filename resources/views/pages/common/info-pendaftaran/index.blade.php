<x-guest-layout>

    <x-stack class="items-center justify-center w-full pt-20 overflow-hidden md:pt-40">

        <x-stack class="w-full max-w-7xl px-4 md:px-12 gap-8 py-8 md:py-16 [&>div]:rounded-xl z-[1]">

            <h1 class="text-2xl font-bold md:text-4xl">
                Linimasa Pendaftaran
            </h1>

            {{-- Jalur Nasional --}}
            <x-box-wrapper
                class="w-full p-6 space-y-8 bg-secondary-100 md:p-10 lg:p-14"
                x-data="{
                    jalurNasional: 'SNBP',
                    viewJalur: function(value) {
                        this.jalurNasional = value;
                    },
                }"
            >

                <x-stack class="w-full space-y-4">

                    <h1 class="text-2xl font-bold md:text-4xl">
                        Jalur Nasional
                    </h1>

                    <x-group class="pb-2 gap-3 md:gap-6 [&>button]:h-11 [&>button]:px-8 ">
                        <button
                            class="font-bold rounded-lg md:rounded-xl text-surface-300"
                            x-on:click="viewJalur('SNBP')"
                            x-bind:disabled="jalurNasional === 'SNBP'"
                            x-bind:class="jalurNasional === 'SNBP' ?
                                'bg-primary text-white hover:cursor-not-allowed' :
                                'bg-transparent border border-surface-300 hover:bg-primary-200 hover:text-accent-100 hover:border-0'"
                        >
                            SNBP
                        </button>
                        <button
                            class="font-bold rounded-lg md:rounded-xl text-surface-300"
                            x-on:click="viewJalur('SNBT')"
                            x-bind:disabled="jalurNasional === 'SNBT'"
                            x-bind:class="jalurNasional === 'SNBT' ?
                                'bg-primary text-white hover:cursor-not-allowed' :
                                'bg-transparent border border-surface-300 hover:bg-primary-200 hover:text-accent-100 hover:border-0'"
                        >
                            SNBT
                        </button>
                    </x-group>

                </x-stack>

                <x-stack
                    x-show="jalurNasional === 'SNBP'"
                    class="w-full space-y-8"
                >
                    @foreach ($jalurNasional_SNBP as $item)
                        <x-group class="items-center w-full gap-2 md:gap-12">

                            <span class="text-2xl font-bold text-primary md:w-1/4">
                                {{ $item['date'] }}
                            </span>
                            <x-stack class="md:flex-1">
                                <span class="text-xl font-bold">
                                    {{ $item['type'] }}
                                </span>
                                <span>
                                    {{ $item['description'] ?? '' }}
                                </span>
                            </x-stack>
                        </x-group>
                    @endforeach

                </x-stack>

                <x-stack
                    x-show="jalurNasional === 'SNBT'"
                    class="w-full space-y-8"
                >
                    @foreach ($jalurNasional_SNBT as $item)
                        <x-group class="items-center w-full gap-2 md:gap-12">

                            <span class="text-2xl font-bold text-primary md:w-1/4">
                                {{ $item['date'] }}
                            </span>
                            <x-stack class="md:flex-1">
                                <span class="text-xl font-bold">
                                    {{ $item['type'] }}
                                </span>
                                <span>
                                    {{ $item['description'] ?? '' }}
                                </span>
                            </x-stack>
                        </x-group>
                    @endforeach

                </x-stack>

            </x-box-wrapper>

            {{-- Jalur Mandiri --}}
            <x-box-wrapper
                class="w-full p-6 space-y-8 bg-secondary-100 md:p-10 lg:p-14"
                x-data="{
                    jalurMandiri: 'SM-UTBK',
                    viewJalur: function(value) {
                        this.jalurMandiri = value;
                    },
                }"
            >

                <x-stack class="w-full space-y-4">

                    <h1 class="text-2xl font-bold md:text-4xl">
                        Jalur Mandiri
                    </h1>

                    <x-group class="pb-2 gap-3 md:gap-6 [&>button]:h-11 [&>button]:px-8 ">
                        <button
                            class="font-bold rounded-lg md:rounded-xl text-surface-300"
                            x-on:click="viewJalur('SM-UTBK')"
                            x-bind:disabled="jalurMandiri === 'SM-UTBK'"
                            x-bind:class="jalurMandiri === 'SM-UTBK' ?
                                'bg-primary text-white hover:cursor-not-allowed' :
                                'bg-transparent border border-surface-300 hover:bg-primary-200 hover:text-accent-100 hover:border-0'"
                        >
                            SM-UTBK
                        </button>
                        <button
                            class="font-bold rounded-lg md:rounded-xl text-surface-300"
                            x-on:click="viewJalur('SM-PSB')"
                            x-bind:disabled="jalurMandiri === 'SM-PSB'"
                            x-bind:class="jalurMandiri === 'SM-PSB' ?
                                'bg-primary text-white hover:cursor-not-allowed' :
                                'bg-transparent border border-surface-300 hover:bg-primary-200 hover:text-accent-100 hover:border-0'"
                        >
                            SM-PSB
                        </button>
                    </x-group>

                </x-stack>


                <x-stack
                    class="w-full space-y-8"
                    x-show="jalurMandiri === 'SM-UTBK'"
                >

                    @foreach ($jalurMandiri_UTBK as $item)
                        <x-group class="items-center w-full gap-2 md:gap-12">

                            <span class="text-2xl font-bold text-primary md:w-1/4">
                                {{ $item['date'] }}
                            </span>
                            <x-stack class="md:flex-1">
                                <span class="text-xl font-bold">
                                    {{ $item['type'] }}
                                </span>
                                <span>
                                    {{ $item['description'] ?? '' }}
                                </span>
                            </x-stack>
                        </x-group>
                    @endforeach

                </x-stack>

                <x-stack
                    class="w-full space-y-8"
                    x-show="jalurMandiri === 'SM-PSB'"
                >

                    @foreach ($jalurMandiri_PSB as $item)
                        <x-group class="items-center w-full gap-2 md:gap-12">

                            <span class="text-2xl font-bold text-primary md:w-1/4">
                                {{ $item['date'] }}
                            </span>
                            <x-stack class="md:flex-1">
                                <span class="text-xl font-bold">
                                    {{ $item['type'] }}
                                </span>
                                <span>
                                    {{ $item['description'] ?? '' }}
                                </span>
                            </x-stack>
                        </x-group>
                    @endforeach

                </x-stack>
            </x-box-wrapper>


        </x-stack>


        <x-box class="w-full relative z-[0] min-[2160px]:hidden">
            <x-image
                class="object-cover w-full absolute -bottom-[10rem]"
                src="{{ Reference::vector('campus_and_park.svg') }}"
                loading="vector"
            />
        </x-box>

    </x-stack>

    @push('scripts')
        <script></script>
    @endpush

</x-guest-layout>
