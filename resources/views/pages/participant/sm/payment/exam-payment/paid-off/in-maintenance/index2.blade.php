<x-guest-layout no-header>
    <x-stack class="w-full min-h-full items-center px-3 md:px-0">
        
        <x-header-pre-user />

        <x-group class="w-full max-w-3xl md:min-h-full md:flex-1 md:items-center py-4 md:py-12">
            <x-stack class="w-full gap-4 md:gap-6">
                <x-page-label text="Jalur Ujian Mandiri Gelombang 1 Telah Berakhir!" />
                <x-box-wrapper class="w-full px-5 md:px-8 py-6 rounded-lg md:rounded-xl">
                    <x-stack class="w-full">
                        <x-box class="font-semilight">
                            <span class="font-bold ">Data Anda telah masuk ke dalam kampus Institute Teknologi BJ Habibie</span>
                            tetapi jalur gelombang 1 telah berakhir. Silahkan tunggu informasi lebih lanjut terkait jalur ujian mandiri gelombang 2!
                        </x-box>
                        <img
                            src="{{ asset('images/not-available.svg') }}"
                            class="w-1/2 py-12 mx-auto opacity-50"
                        >
                    </x-stack>
                </x-box-wrapper>
            </x-stack>
        </x-group>
    </x-stack>
</x-guest-layout>
