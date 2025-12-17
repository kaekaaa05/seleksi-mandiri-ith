<x-user.leader>

    <x-stack class="panel-root">
        
        <x-box-wrapper class="section-box">

            <x-group
                class="w-full max-md:space-y-2 max-md:[&>*]:w-full"
                justify="between"
            >
                <h1 class="text-3xl font-bold text-primary">
                    Dashboard
                </h1>
                {{-- <x-button
                    class="space-x-4 bg-transparent border hover:bg-primary-100 text-primary border-primary hover:text-white md:rounded-lg"
                >
                    <x-text>Unduh Laporan</x-text>
                    <i class="text-xl ph ph-download-simple"></i>
                </x-button> --}}
            </x-group>

        </x-box-wrapper>

        <x-grid class="w-full gap-2 md:grid-cols-2 md:gap-3">

            <x-box-wrapper class="w-full text-center md:rounded-xl">
                <x-stack class="justify-center h-full px-4 py-8 space-y-3 md:space-y-6">
                    <span class="w-full mx-auto text-2xl font-bold text-primary">
                        Status Pembayaran Biaya Pendaftaran
                    </span>
                    <x-chart.doughnut
                        title="Status Pembayaran Biaya Pendaftaran"
                        labels="['Sudah Bayar', 'Belum Bayar']"
                        values="[{{ $camabaSmExamPayment }}, {{ $camabaSmTotal }}]"
                        caption="Peserta telah membayar Biaya Pendaftaran."
                    />
                </x-stack>
            </x-box-wrapper>

            <x-box-wrapper class="w-full text-center md:rounded-xl md:grow">
                <x-stack class="justify-center h-full px-4 py-8 space-y-3 md:space-y-8">
                    <span class="w-full mx-auto text-2xl font-bold text-primary">
                        Status Pembayaran UKT Awal Camaba
                    </span>
                    <x-chart.doughnut
                        title="Status Pembayaran UKT Awal"
                        labels="['Sudah Bayar', 'Belum Bayar']"
                        values="[{{ $paidCamaba ?? '0' }}, {{ $verifiedDocuments ?? '0' }}]"
                        caption="Camaba telah membayar UKT awal"
                    />
                </x-stack>
            </x-box-wrapper>

        </x-grid>

        <x-grid class="w-full grid-cols-1 gap-2 md:grid-cols-2 md:gap-3 ">

            <x-box-wrapper class="w-full p-6 md:rounded-xl md:p-10">
                <x-stack class="space-y-4">

                    <x-group class="w-full text-2xl font-bold md:space-x-4 ">
                        <span class="text-primary max-md:w-full md:flex-1">
                            Jumlah Mahasiswa Baru
                        </span>
                        <span class="mb-auto text-accent-100">
                            {{ $mabaCount }}
                        </span>
                        <x-stack class="w-full">
                            <span class="text-lg font-semibold text-base-300">
                                Detail Tiap Prodi
                            </span>
                        </x-stack>
                        <x-stack
                            class="w-full space-y-2 h-[20rem] overflow-y-auto font-bold my-2 scrollbar-hide rounded-lg"
                        >
                            @foreach($studentCountByStudyPrograms as $studentCountByStudyProgram)
                            <x-group
                                class="justify-between w-full px-4 py-2 border rounded-lg border-primary"
                            >
                                <span class="text-lg text-primary">{{$studentCountByStudyProgram->name}}</span>
                                <span class="text-lg text-accent-100">{{$studentCountByStudyProgram->count}}</span>
                            </x-group>
                            @endforeach
                        </x-stack>
                    </x-group>
                </x-stack>
            </x-box-wrapper>

            <x-stack class="h-full space-y-2 md:space-y-3">

                <x-box-wrapper class="w-full p-8 md:rounded-xl grow">

                    <x-group class="items-center h-full md:space-x-4">
                        <span class="text-2xl font-bold text-primary max-md:w-full md:flex-1">
                            Total Camaba Data Diverifikasi
                        </span>
                        <x-group class="text-2xl font-bold max-md:w-full">
                            <span class="text-accent-100">
                                {{ $verifiedDocuments }}
                            </span>
                            <span class="text-gray-500">
                                /
                            </span>
                            <span class="text-base-300">
                                {{ $camabaCount }}
                            </span>
                        </x-group>
                    </x-group>
                </x-box-wrapper>

                {{-- <x-box-wrapper class="w-full p-8 md:rounded-xl">
                    <x-stack>
                        <span class="text-2xl font-bold text-primary">
                            Biaya Pendaftaran Diterima
                        </span>
                        <span class="text-2xl font-bold text-accent-100">
                            Rp.45.000.000,-
                        </span>
                    </x-stack>
                </x-box-wrapper> --}}

                <x-box-wrapper class="w-full p-8 md:rounded-xl grow">
                    <x-stack class="justify-center h-full">
                        <span class="text-2xl font-bold text-primary">
                            UKT Diterima
                        </span>
                        <span class="text-2xl font-bold text-accent-100">
                            Rp. {{ $totalPaidTuition }}
                        </span>
                    </x-stack>
                </x-box-wrapper>

            </x-stack>
        </x-grid>

    </x-stack>

</x-user.leader>
