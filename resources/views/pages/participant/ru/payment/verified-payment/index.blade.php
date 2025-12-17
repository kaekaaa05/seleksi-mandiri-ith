<x-user.participant-ru>
    <x-stack class="panel-root">

        <x-group class="w-full justify-between">
            <x-page-title text="Pembayaran UKT" />
        </x-group>

        <x-stack class="w-full gap-y-2">
            {{-- <x-page-label
                text="Batas waktu untuk melengkapi data dan pembayaran UKT awal adalah
                28 Januari  2024."
            >
            </x-page-label> --}}
        </x-stack>

        <x-box-wrapper class="w-full p-8">

            <x-stack class="gap-y-7">

                <x-group class="gap-x-5">
                    <i class="mb-auto text-5xl ph ph-check text-success-200"></i>

                    <x-stack class="flex-1 gap-y-2">

                        <span class="text-4xl text-success-200">Kamu Telah Melakukan Pembayaran</span>
                        <span class="text-xl font-bold">Selamat datang di Institut Teknologi Bacharuddin Jusuf Habibie!</span>

                    </x-stack>
                </x-group>

                <div class="h-[1px] w-full bg-gray-400"></div>

                <x-stack class="gap-y-1">
                    <span class="text-xl">
                        Besaran Nilai Uang Kuliah Tunggal Anda yang Telah
                        Ditentukan oleh Tim Verifikasi Berkas adalah:
                    </span>
                    <span class="text-xl font-bold">{{ $user->tuition->payment->amount }}</span>
                </x-stack>

                <!-- <x-button
                    disabled
                    class="w-full"
                >Bayar Uang Kuliah Tunggal</x-button> -->

            </x-stack>
        </x-box-wrapper>

        <x-box-wrapper class="w-full p-8">
            <x-stack class="gap-y-3">

                <span class="text-3xl font-semibold text-primary">Akun Pembayaran</span>
                <span class="text-gray-400">
                    Akun Anda akan muncul ketika sudah
                    melakukan pembayaran UKT Awal
                </span>

                <x-stack class="w-full gap-y-1">

                    <x-record label="Status Pembayaran">
                        <span class="font-bold text-success-200">Terbayar</span>
                    </x-record>
                    <x-record label="Bank Pembayaran">
                        Bank Tabungan Negara (BTN)
                    </x-record>
                    <x-record label="Nomor Induk Mahasiswa (NIM)">
                        {{ $student->std_iden_number ?? '-' }}
                    </x-record>

                </x-stack>

            </x-stack>
        </x-box-wrapper>

        <x-box-wrapper class="w-full p-8">
            <x-stack class="w-full gap-3">
                <x-stack class="w-full gap-1">
                    <span class="text-2xl font-semibold text-primary">
                        Data Ukuran Jas Almamater
                    </span>
                    <span class="text-sm font-light">
                        Silahkan pilih ukuran jas almamater Anda
                    </span>
                </x-stack>

                <form 
                    class="w-full" 
                    x-on:submit.prevent="$wire.save()"
            >

                    <x-select
                        label="Ukuran Baju"
                        wire:model="size"
                        :data="Options::shirtSize()"
                    />
                    <x-group class="w-full justify-end">
                        <x-button
                            type="submit"
                            x-bind:disabled="{{ $status }}"
                        >
                            Simpan
                        </x-button>
                    </x-group>

                </form>
            </x-stack>
        </x-box-wrapper>

    </x-stack>

</x-user.participant-ru>
