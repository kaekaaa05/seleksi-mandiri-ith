<x-guest-layout
    no-header
    x-data="{
        postData: {
            first_choice: '{{ $user->profile->study_program_id_1 }}',
            second_choice: '{{ $user->profile->study_program_id_2 }}',
            third_choice: '{{ $user->profile->study_program_id_3 }}',
            fourth_choice: '{{ $user->profile->study_program_id_4 }}',
        }
    }"
>
    <x-stack class="w-full">

        <x-header-pre-user />

        <x-stack
            x-data="{ atmModalBTN: false, mbankModalBTN: false, tellerModalBTN: false, atmModalMandiri: false, mbankModalMandiri: false, tellerModalMandiri: false }"
            class="w-full py-5 mt-5 max-md:p-5"
        >

            <x-stack class="flex mx-auto gap-y-8">
                <span class="mx-auto text-3xl font-semibold text-primary ">Pembayaran Uang Ujian
                    Seleksi
                    Mandiri</span>
                <x-grid class="w-full grid-cols-2 gap-3 max-md:grid-cols-1 ">
                    <x-payment
                        img="images/bank-btn.svg"
                        borderActive
                        bankTitle="Bank Tabungan Negara (BTN)"
                        virtualNumber="{{ $user->examPayments->va_btn }}"
                        nominal="{{ $user->examPayments->payment->amount }}"
                        status="{{ !$status ? '0' : '1' }}"
                    >

                        <x-group class="flex-1 gap-x-1">

                            <x-button
                                x-on:click="atmModalBTN = !atmModalBTN"
                                class="w-10 h-10 p-8 border border-primary"
                            >
                                <x-stack class="text-base-300">
                                    <div class="mx-auto">
                                        <i class="text-xl ph ph-credit-card"></i>
                                    </div>
                                    <span>ATM</span>
                                </x-stack>
                            </x-button>

                            <x-button
                                x-on:click="tellerModalBTN = !tellerModalBTN"
                                class="w-10 h-10 p-8 border border-primary"
                            >
                                <x-stack class="text-base-300">
                                    <div class="mx-auto">
                                        <i class="text-xl ph ph-headset"></i>
                                    </div>
                                    <span>Teller</span>
                                </x-stack>
                            </x-button>

                            <x-button
                                x-on:click="mbankModalBTN = !mbankModalBTN"
                                class="w-10 h-10 p-8 border border-primary"
                            >
                                <x-stack class="text-base-300">
                                    <div class="mx-auto">
                                        <i class="text-xl ph ph-device-mobile"></i>
                                    </div>
                                    <span>Mobile</span>
                                </x-stack>
                            </x-button>

                        </x-group>

                    </x-payment>
                    <x-payment
                        img="images/bank-mandiri.svg"
                        bankTitle="Bank Mandiri"
                        virtualNumber="Belum Tersedia"
                        borderActive
                        nominal="Rp.0"
                        disabled
                    >

                        <x-group class="gap-x-1">

                            <x-button
                                disabled
                                x-on:click="atmModalMandiri = !atmModalMandiri"
                                class="w-12 h-12 p-8 bg-transparent border border-primary"
                            >
                                <x-stack class="text-base-300">
                                    <div class="mx-auto">
                                        <i class="text-xl ph ph-credit-card"></i>
                                    </div>
                                    <span>ATM</span>
                                </x-stack>
                            </x-button>

                            <x-button
                                disabled
                                x-on:click="tellerModalMandiri = !tellerModalMandiri"
                                class="w-12 h-12 p-8 bg-transparent border border-primary"
                            >
                                <x-stack class="text-base-300">
                                    <div class="mx-auto">
                                        <i class="text-xl ph ph-headset "></i>
                                    </div>
                                    <span>Teller</span>
                                </x-stack>
                            </x-button>

                            <x-button
                                disabled
                                x-on:click="mbankModalMandiri = !mbankModalMandiri"
                                class="w-12 h-12 p-8 bg-transparent border border-primary"
                            >
                                <x-stack class="text-base-300">
                                    {{-- <div class="flex mx-auto"> --}}
                                    <div class="mx-auto">
                                        <i class="text-xl ph ph-device-mobile "></i>
                                    </div>
                                    <span>Mobile</span>
                                </x-stack>
                            </x-button>

                        </x-group>
                    </x-payment>
                </x-grid>

                @if ($status == true)
                    {{-- <x-page-label text="Data Anda telah masuk ke dalam kampus Institute Teknologi BJ Habibie tetapi jalur gelombang 1 telah berakhir." />
                    <x-page-label text="Silahkan tunggu informasi lebih lanjut terkait jalur ujian mandiri gelombang 2!" /> --}}
                    <x-box-wrapper
                        x-data="{ checked: false }"
                        class="w-full"
                    >
                        <x-stack class="w-full p-8 gap-y-5 max-md:p-3">
                            <x-stack>
                                <span class="text-2xl font-semibold text-primary">Pilih Program
                                    Studi</span>
                                <span class="text-surface-300">Silahkan memilih program studi</span>
                            </x-stack>

                            <x-grid class="grid w-full grid-cols-2 gap-x-3 max-md:grid-cols-1">
                                <x-select
                                    label="Pilihan Pertama"
                                    :data="Options::studyProgram(true)"
                                    x-model="postData.first_choice"
                                />
                                <x-select
                                    label="Pilihan Kedua"
                                    :data="Options::studyProgram(true)"
                                    x-model="postData.second_choice"
                                />
                                <x-select
                                    label="Pilihan Ketiga"
                                    :data="Options::studyProgram(true)"
                                    x-model="postData.third_choice"
                                />
                                <x-select
                                    label="Pilihan Keempat"
                                    :data="Options::studyProgram(true)"
                                    x-model="postData.fourth_choice"
                                />
                                </span>
                            </x-grid>
                            <x-input.checkbox
                                x-model="checked"
                                label="Dengan menceklis checkbox di sebelah, kamu mengonfirmasi program studi yang kamu pilih."
                            />
                            <x-button
                                x-bind:disabled="!checked"
                                wire:loading.attr="disabled"
                                wire:loading.class='hover:!bg-surface-200'
                                x-on:click="() => {
                                    $wire.choosingStudyProgram(postData)
                                }"
                            >
                                <x-mini-loader wire:loading.class.remove='hidden' />
                                Konfirmasi
                            </x-button>
                        </x-stack>
                    </x-box-wrapper>
                @endif
            </x-stack>

            <x-base-modal
                title="Tata Cara Pembayaran"
                titleClass="bg-info-100"
                model="atmModalBTN"
            >
                <x-stack>

                    <x-group class="w-full px-5 gap-x-5">
                        <div class="flex mb-auto rounded-full bg-info-100">
                            <i class="p-1 text-5xl text-white ph ph-warning-circle"></i>
                        </div>
                        <x-stack>
                            <span class="text-2xl text-info-100">Melalui ATM Bank BTN</span>
                        </x-stack>
                    </x-group>
                    <x-grid class="w-full grid-cols-2 p-5 mx-5 max-md:grid max-md:grid-cols-1">
                        <ol class="font-normal list-decimal">
                            <li>Masukkan kartu ATM dan PIN.</li>
                            <li>Pilih Transaksi Lainnya.</li>
                            <li>Pilih Pembayaran.</li>
                            <li>Pilih Multi Payment.</li>
                            <li>Pilih Virtual Account.</li>
                            <li>Masukkan No VA dari Kode Virtual Account(VA) dari website
                                admission.ith.ac.id.
                            </li>
                        </ol>
                        <ol
                            class="list-decimal"
                            start="7"
                        >
                            <li>Pastikan Data sudah benar, kemudian pilih Benar. Cetak Resi.</li>
                            <li>Transaksi Selesai.</li>
                            <li>Simpan Struk Pembayaran.</li>
                            <li>Silahkan kembali ke website untuk mengecek status pembayaran.
                            </li>
                        </ol>
                    </x-grid>

                </x-stack>
            </x-base-modal>

            <x-base-modal
                title="Tata Cara Pembayaran"
                titleClass="bg-info-100"
                model="tellerModalBTN"
            >
                <x-stack>

                    <x-group class="w-full px-5 gap-x-5">
                        <div class="flex mb-auto rounded-full bg-info-100">
                            <i class="p-1 text-5xl text-white ph ph-warning-circle"></i>
                        </div>
                        <x-stack>
                            <span class="text-2xl text-info-100">Melalui Teller Bank BTN</span>
                        </x-stack>
                    </x-group>
                    <x-grid
                        class="w-full grid-cols-2 p-5 mx-5 gap-x-3 max-md:grid max-md:grid-cols-1"
                    >
                        <ol class="list-decimal">
                            <li>Berikan nomor VA pada Teller Bank BTN terdekat.</li>
                            <li>Teller akan menginfokan nominal yang harus dibayar.</li>
                            <li>Serahkan uang pada Teller sesuai nominal tagihan.</li>
                        </ol>
                        <ol
                            class="list-decimal"
                            start="4"
                        >
                            <li>Terima resi pembayaran dari Teller</li>
                            <li>Transaksi Selesai.</li>
                            <li>Simpan Struk Pembayaran.</li>
                            <li>Silahkan Kembali ke website untuk mengecek status pembayaran.
                            </li>
                        </ol>
                    </x-grid>

                </x-stack>
            </x-base-modal>

            <x-base-modal
                title="Tata Cara Pembayaran"
                titleClass="bg-info-100"
                model="mbankModalBTN"
            >
                <x-stack>

                    <x-group class="w-full px-5 gap-x-5">
                        <div class="flex mb-auto rounded-full bg-info-100">
                            <i class="p-1 text-5xl text-white ph ph-warning-circle"></i>
                        </div>
                        <x-stack>
                            <span class="text-2xl text-info-100">Melalui Mobile Bank BTN</span>
                        </x-stack>
                    </x-group>
                    <x-grid
                        class="w-full grid-cols-2 p-5 mx-5 gap-x-8 max-md:grid max-md:grid-cols-1"
                    >
                        <ol class="list-decimal">
                            <li>Masuk ke aplikasi Mobile Banking Bank BTN, kemudian “Login“ ke
                                m-Banking
                                BTN.</li>
                            <li>Pada menu utama, pilih menu PEMBAYARAN.</li>
                            <li>Pilih Menu Virtual Account.</li>
                            <li>Isikan nomor Kode Virtual Account(VA) dari pada website
                                admission.ith.ac.id.
                            </li>
                        </ol>
                        <ol
                            class="list-decimal"
                            start="7"
                        >
                            <li>Input amount (biaya) yang akan dibayarkan, PIN m-Banking, dan
                                m-token
                                yang
                                dikirimkan melalui sms lalu kirim.</li>
                            <li>Transaksi Sukses! simpan struk sebagai bukti pembayaran.</li>
                            <li>Silahkan Kembali ke website untuk mengecek status pembayaran.
                            </li>
                        </ol>
                    </x-grid>

                </x-stack>
            </x-base-modal>

            <x-base-modal
                title="Tata Cara Pembayaran"
                titleClass="bg-info-100"
                model="atmModalMandiri"
            >
                <x-stack>

                    <x-group class="w-full px-5 gap-x-5">
                        <div class="flex mb-auto rounded-full bg-info-100">
                            <i class="p-1 text-5xl text-white ph ph-warning-circle"></i>
                        </div>
                        <x-stack>
                            <span class="text-2xl text-info-100">Melalui ATM Bank Mandiri</span>
                        </x-stack>
                    </x-group>
                    <x-grid class="w-full grid-cols-2 p-5 mx-5 max-md:grid max-md:grid-cols-1">
                        <ol class="font-normal list-decimal">
                            <li>Masukkan kartu ATM dan PIN.</li>
                            <li>Pilih Transaksi Lainnya.</li>
                            <li>Pilih Pembayaran.</li>
                            <li>Pilih Multi Payment.</li>
                            <li>Pilih Virtual Account.</li>
                            <li>Masukkan No VA dari Kode Virtual Account(VA) dari website
                                admission.ith.ac.id.
                            </li>
                        </ol>
                        <ol
                            class="list-decimal"
                            start="7"
                        >
                            <li>Pastikan Data sudah benar, kemudian pilih Benar. Cetak Resi.</li>
                            <li>Transaksi Selesai.</li>
                            <li>Simpan Struk Pembayaran.</li>
                            <li>Silahkan Kembali ke website untuk mengecek status pembayaran.
                            </li>
                        </ol>
                    </x-grid>

                </x-stack>
            </x-base-modal>

            <x-base-modal
                title="Tata Cara Pembayaran"
                titleClass="bg-info-100"
                model="tellerModalMandiri"
            >
                <x-stack>

                    <x-group class="w-full px-5 gap-x-5">
                        <div class="flex mb-auto rounded-full bg-info-100">
                            <i class="p-1 text-5xl text-white ph ph-warning-circle"></i>
                        </div>
                        <x-stack>
                            <span class="text-2xl text-info-100">Melalui Teller Bank Mandiri</span>
                        </x-stack>
                    </x-group>
                    <x-grid
                        class="w-full grid-cols-2 p-5 mx-5 gap-x-3 max-md:grid max-md:grid-cols-1"
                    >
                        <ol class="list-decimal">
                            <li>Berikan nomor VA pada Teller Bank Mandiri terdekat.</li>
                            <li>Teller akan menginfokan nominal yang harus dibayar.</li>
                            <li>Serahkan uang pada Teller sesuai nominal tagihan.</li>
                        </ol>
                        <ol
                            class="list-decimal"
                            start="4"
                        >
                            <li>Terima resi pembayaran dari Teller</li>
                            <li>Transaksi Selesai.</li>
                            <li>Simpan Struk Pembayaran.</li>
                            <li>Silahkan Kembali ke website untuk mengecek status pembayaran.
                            </li>
                        </ol>
                    </x-grid>

                </x-stack>
            </x-base-modal>

            <x-base-modal
                title="Tata Cara Pembayaran"
                titleClass="bg-info-100"
                model="mbankModalMandiri"
            >
                <x-stack>

                    <x-group class="w-full px-5 gap-x-5">
                        <div class="flex mb-auto rounded-full bg-info-100">
                            <i class="p-1 text-5xl text-white ph ph-warning-circle"></i>
                        </div>
                        <x-stack>
                            <span class="text-2xl text-info-100">Melalui Modal Bank Mandiri</span>
                        </x-stack>
                    </x-group>
                    <x-grid
                        class="w-full grid-cols-2 p-5 mx-5 gap-x-8 max-md:grid max-md:grid-cols-1"
                    >
                        <ol class="list-decimal">
                            <li>Masuk ke aplikasi Mobile Banking Bank Mandiri, kemudian “Login“ ke
                                m-Banking
                                Mandiri.</li>
                            <li>Pada menu utama, pilih menu PEMBAYARAN.</li>
                            <li>Pilih Menu Virtual Account.</li>
                            <li>Isikan nomor Kode Virtual Account(VA) dari pada website
                                admission.ith.ac.id.
                            </li>
                        </ol>
                        <ol
                            class="list-decimal"
                            start="7"
                        >
                            <li>Input amount (biaya) yang akan dibayarkan, PIN m-Banking, dan
                                m-token
                                yang
                                dikirimkan melalui sms lalu kirim.</li>
                            <li>Transaksi Sukses! simpan struk sebagai bukti pembayaran.</li>
                            <li>Silahkan Kembali ke website untuk mengecek status pembayaran.
                            </li>
                        </ol>
                    </x-grid>

                </x-stack>
            </x-base-modal>
        </x-stack>
    </x-stack>
</x-guest-layout>
