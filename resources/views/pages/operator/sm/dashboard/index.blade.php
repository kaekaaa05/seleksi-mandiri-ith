<x-user.operator-sm>
    <x-stack class="w-full space-y-2 md:space-y-3">

        <x-box-wrapper class="w-full px-5 py-6 md:px-12 md:py-8 md:rounded-xl">

            <x-group
                justify="between"
                class="w-full"
            >
                <span class="text-3xl font-semibold text-primary">Dashboard</span>

                <x-button
                    class="bg-transparent border rounded-lg group border-primary gap-x-2 hover:bg-primary"
                >
                    <span class="font-semibold text-primary group-hover:text-white">Unduh
                        Laporan</span>
                    <i
                        class="text-xl font-semibold ph ph-download-simple text-primary group-hover:text-white"></i>
                </x-button>

            </x-group>

        </x-box-wrapper>

        <x-grid class="grid w-full grid-cols-2 gap-x-3 max-md:grid-cols-1 max-md:gap-y-3">

            <x-box-wrapper class="w-full px-5 py-6 md:px-12 md:py-8 md:rounded-xl">
                <x-stack class="items-center w-full p-5 gap-y-3">
                    <x-stack class="items-center text-3xl font-semibold text-center text-primary">
                        <span>Status Pembayaran Biaya Pendaftaran</span>
                    </x-stack>
                    <x-chart.doughnut
                        title="Status Pembayaran Biaya Ujian"
                        labels="['Sudah Bayar', 'Belum Bayar']"
                        values="[{{ $camabaExamPayment }}, {{ $camabaCount }}]"
                        caption="Camaba telah membayar biaya ujian"
                        class="items-center my-7"
                    />
                </x-stack>
            </x-box-wrapper>

            <x-box-wrapper class="w-full px-5 py-6 md:px-12 md:py-8 md:rounded-xl">
                <x-stack class="items-center w-full p-5 gap-y-3">
                    <x-stack class="items-center text-3xl font-semibold text-center text-primary">
                        <span>Status Pembayaran UKT Awal Camaba</span>
                    </x-stack>
                    <x-chart.doughnut
                        title="Status Pembayaran UKT Awal"
                        labels="['Sudah Bayar', 'Belum Bayar']"
                        values="[{{ $paidCamaba }}, {{ $camabaCount }}]"
                        caption="Camaba telah membayar UKT awal"
                        class="mx-auto my-7"
                    />
                </x-stack>
            </x-box-wrapper>
        </x-grid>

        <x-grid class="grid w-full grid-cols-2 gap-x-3 max-md:grid-cols-1 max-md:gap-y-3">
            <x-box-wrapper class="p-10 px-5 py-6 md:px-12 md:py-8 md:rounded-xl">
                <x-stack>
                    <x-group
                        justify="between"
                        class="w-full"
                    >
                        <span class="text-3xl font-semibold text-primary">Jumlah Camaba Yang Telah Lulus</span>
                        <span class="text-2xl font-semibold text-accent-200">{{ $studentCount }}</span>
                    </x-group>
                    <span class="text-xl font-bold text-base-300">
                        Detail Tiap Prodi
                    </span>

                    <x-stack
                        class="w-full space-y-2 h-[20rem] overflow-y-auto font-bold my-2 scrollbar-hide rounded-lg"
                    >
                        @foreach($studentCountByStudyPrograms as $studentCountByStudyProgram)
                        <x-group
                            class="justify-between w-full px-4 py-2 border rounded-lg border-primary"
                        >
                            <span class="text-primary text-lg">{{$studentCountByStudyProgram->name}}</span>
                            <span class="text-accent-100 text-lg">{{$studentCountByStudyProgram->count}}</span>
                        </x-group>
                        @endforeach
                    </x-stack>
                </x-stack>
            </x-box-wrapper>

            <x-stack class="w-full gap-y-3">
                <x-box-wrapper class="w-full h-full px-5 py-6 md:px-12 md:py-8 md:rounded-xl">
                    <x-stack class="items-center w-full">
                        <span class="text-3xl font-semibold text-primary">Biaya Pendaftaran
                            Diterima</span>
                        <span class="text-3xl font-semibold text-accent-200">Rp. {{ $totalExamPayment }}</span>
                    </x-stack>
                </x-box-wrapper>

                <x-box-wrapper class="w-full h-full px-5 py-6 md:px-12 md:py-8 md:rounded-xl">
                    <x-group
                        justify="between"
                        class="w-full"
                    >
                        <x-stack>
                            <span class="text-3xl font-semibold text-primary">Total Camaba
                                Data</span>
                            <span class="text-3xl font-semibold text-primary">Diverifikasi</span>
                        </x-stack>
                        <x-group>
                            <span class="text-3xl font-semibold text-accent-200">{{ $verifiedCamaba }}</span>
                            <span class="text-3xl font-semibold text-base-300">/{{ $camabaCount }}</span>
                        </x-group>
                    </x-group>
                </x-box-wrapper>

                <x-box-wrapper class="w-full h-full px-5 py-6 md:px-12 md:py-8 md:rounded-xl">
                    <x-stack class="items-center w-full">
                        <span class="text-3xl font-semibold text-primary">UKT Diterima</span>
                        <span class="text-3xl font-semibold text-accent-200">Rp. {{ $totalPaidTuition }}</span>
                    </x-stack>
                </x-box-wrapper>

            </x-stack>
        </x-grid>
    </x-stack>
</x-user.operator-sm>
