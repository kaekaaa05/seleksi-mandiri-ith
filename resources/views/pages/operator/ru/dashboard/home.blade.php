<x-user.operator-ru>
    <x-stack class="panel-root">

        <x-box-wrapper class="section-box">

            <x-group class="w-full justify-between">
                <span class="text-3xl font-semibold text-primary">Dashboard</span>
                {{-- <x-button class="bg-transparent border rounded-lg border-primary gap-x-2 group hover:bg-primary">
                    <span class="font-semibold text-primary group-hover:text-white">Unduh Laporan</span>
                    <i class="text-xl font-semibold ph ph-download-simple text-primary group-hover:text-white"></i>
                </x-button> --}}
            </x-group>

        </x-box-wrapper>

        <x-grid class="w-full md:grid-cols-2 gap-x-3 max-md:grid-cols-1 max-md:gap-y-3">

            <x-box-wrapper class="section-box">

                <x-stack>
                    <x-group
                        justify="between"
                        class="w-full"
                    >
                        <span class="text-3xl font-semibold text-primary">Jumlah Camaba</span>
                        <span
                            class="text-2xl font-semibold text-accent-200">{{ $camabaCount }}</span>
                    </x-group>
                    <span class="text-xl font-bold text-base-300">
                        Detail Tiap Prodi
                    </span>

                    <x-stack
                        class="w-full space-y-2 h-[20rem] overflow-y-auto font-bold my-2 scrollbar-hide rounded-lg"
                    >

                        @foreach ($camabaDetail as $detail)
                            <x-group
                                class="justify-between w-full px-4 py-2 border rounded-lg border-primary"
                            >
                                <span class="text-primary">{{ $detail->studyProgram1->name }}</span>
                                <span class="text-accent-100">{{ $detail->count }}</span>
                            </x-group>
                        @endforeach

                    </x-stack>
                </x-stack>

            </x-box-wrapper>

            <x-box-wrapper class="w-full px-5 py-6 md:px-12 md:py-8 md:rounded-xl">

                <x-stack class="items-center w-full p-10 gap-y-3">
                    <x-stack class="items-center">
                        <span class="text-3xl font-semibold text-primary">Status Pembayaran
                            UKT</span>
                        <span class="text-3xl font-semibold text-primary">Camaba</span>
                    </x-stack>
                    <x-chart.doughnut
                        title="Status Pembayaran UKT Awal"
                        labels="['Sudah Bayar', 'Belum Bayar']"
                        values="[{{ $paidCamaba }}, {{ $verifiedCamaba }}]"
                        caption="Camaba telah membayar UKT awal"
                        class=""
                    />
                </x-stack>
            </x-box-wrapper>
        </x-grid>

        <x-grid class="grid w-full grid-cols-2 gap-x-3 max-md:grid-cols-1 max-md:gap-y-3">

            <x-box-wrapper class="w-full px-5 py-6 md:px-12 md:py-8 md:rounded-xl">
                <x-group
                    justify="between"
                    class="w-full"
                >
                    <x-stack class="text-3xl font-semibold text-primary">
                        <span>Jumlah Camaba Data</span>
                        <span>Diverifikasi</span>
                    </x-stack>
                    <x-group>
                        <span
                            class="text-3xl font-semibold text-accent-200">{{ $verifiedCamaba }}</span>
                        <span
                            class="text-3xl font-semibold text-base-300">/{{ $camabaCount }}</span>
                    </x-group>
                </x-group>
            </x-box-wrapper>

            <x-box-wrapper class="w-full px-5 py-6 md:px-12 md:py-8 md:rounded-xl">
                <x-stack class="items-center w-full">
                    <span class="text-3xl font-semibold text-primary">Jumlah UKT Diterima</span>
                    <span class="text-3xl font-semibold text-accent-200">Rp
                        {{ $totalPaidTuition }}</span>
                </x-stack>
            </x-box-wrapper>

        </x-grid>
    </x-stack>
</x-user.operator-ru>
