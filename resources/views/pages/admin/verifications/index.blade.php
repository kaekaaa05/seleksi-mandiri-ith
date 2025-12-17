<x-user.admin>
    <x-stack class="panel-root">
        <x-box-wrapper class="section-box">
            <x-group class="w-full justify-between gap-4">
                <x-text class="text-2xl font-bold text-primary md:text-3xl">
                    Verifikasi Data
                </x-text>
                <div class="flex gap-2">
                    <x-button
                        class="bg-green-600 hover:bg-green-700 gap-3 text-white-fix px-3"
                        x-on:click="$wire.exportExcelFilteredData()"
                    >
                        <i class="ph ph-file-xls text-2xl"></i>
                        <span>Export Data</span>
                    </x-button>
                    <x-button
                        class="bg-red-600 hover:bg-red-700 gap-3 text-white-fix px-3"
                        x-on:click="$wire.exportExcelNotVerif()"
                    >
                        <i class="ph ph-file-xls text-2xl"></i>
                        <span>Camaba Belum Daftar Ulang</span>
                    </x-button>
                    <!-- <x-button
                        class="bg-red-600 hover:bg-red-700 gap-3 text-white-fix px-3"
                        x-on:click="$wire.changeAllDisproveStatus()"
                    >
                        <span>Ubah Massal Status Sanggah</span>
                    </x-button> -->
                </div>
            </x-group>
        </x-box-wrapper>

        <x-box-wrapper class="section-box">
            <x-stack class="w-full space-y-3">
                <x-text class="text-xl font-bold text-primary md:text-2xl">
                    Daftar Camaba
                </x-text>
                <x-grid class="w-full md:grid-cols-3 [&>*]:border [&>*]:px-3 [&>*]:py-2 gap-3">
                    <x-group
                        class="justify-between text-lg font-bold border rounded-lg border-primary md:gap-3"
                    >
                        <x-text class="text-primary">
                            Jumlah Camaba SNBP
                        </x-text>
                        <span class="text-accent-100">
                            {{ $snbpCount }}
                        </span>
                    </x-group>
                    <x-group
                        class="justify-between text-lg font-bold border rounded-lg border-primary md:gap-3"
                    >
                        <x-text class="text-primary">
                            Jumlah Camaba SNBT
                        </x-text>
                        <span class="text-accent-100">
                            {{ $snbtCount }}
                        </span>
                    </x-group>
                    <x-group
                        class="justify-between text-lg font-bold border rounded-lg border-primary md:gap-3"
                    >
                        <x-text class="text-primary">
                            Jumlah Camaba Jalur Mandiri
                        </x-text>
                        <span class="text-accent-100">
                            {{ $smCount }}
                        </span>
                    </x-group>
                </x-grid>
                <x-grid class="w-full md:grid-cols-2 [&>*]:border [&>*]:px-3 [&>*]:py-2 gap-3">
                    <x-group
                        class="justify-between text-lg font-bold border rounded-lg border-primary md:gap-3"
                    >
                        <x-text class="text-primary">
                            Jumlah Camaba Data Diverifikasi
                        </x-text>
                        <x-group>
                            <span class="text-accent-100">
                                {{ $verifiedDocuments }} /
                            </span>
                            <span class="text-base-300 ms-1">
                                {{ $camabaCount }}
                            </span>
                        </x-group>
                    </x-group>

                    <x-group
                        class="justify-between text-lg font-bold border rounded-lg border-primary md:gap-3"
                    >
                        <x-text class="text-primary">
                            Jumlah Belum Penentuan UKT
                        </x-text>
                        <x-group>
                            <span class="text-accent-100">
                                {{ $verifiedTuition }} /
                            </span>
                            <span class="text-base-300 ms-1">
                                {{ $camabaCount }}
                            </span>
                        </x-group>
                    </x-group>
                </x-grid>

                <livewire:tables.admin.verifications.camaba-list :key="$table_camaba" />

            </x-stack>

        </x-box-wrapper>

    </x-stack>

</x-user.admin>
