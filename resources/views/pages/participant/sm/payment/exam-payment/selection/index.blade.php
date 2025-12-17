<x-user.participant-sm>
    <x-stack class="w-full">
        <header
            class="top-0 w-full transition-colors duration-300 border bg-base-100 border-b-black/40"
        >
            <x-group class="items-center justify-between px-2 py-3 text-black md:px-10">
                <div class="flex gap-5 font-medium">
                    <img
                        src="{{ Reference::getLogo() }}"
                        class="w-12 h-12 md:w-16 md:h-16"
                    />
                    <x-stack class="mt-1 font-bold text-md max-md:text-sm">
                        <span class="mx-auto text-3xl text-primary max-md:text-xl">Admission</span>
                        <span class=" text-accent-200">Institut Teknologi BJ Habibie</span>
                    </x-stack>
                </div>
            </x-group>
        </header>
        <x-stack
            x-data="{ atmModalBTN: false, mbankModalBTN: false, tellerModalBTN: false, atmModalMandiri: false, mbankModalMandiri: false, tellerModalMandiri: false }"
            class="w-full mt-5 gap-y-4 max-md:p-5"
        >
            <x-stack class="flex mx-auto gap-y-5">
                <span class="mx-auto text-3xl font-semibold text-primary ">Pembayaran Uang Ujian
                    Seleksi
                    Mandiri</span>
                {{-- <x-page-label
                    class="mx-auto w-fit"
                    text="Batas waktu untuk melakukan Pembayaran Uang Ujian adalah 28 Januari 2024"
                /> --}}
                <x-grid class="w-full grid-cols-2 gap-3 max-md:grid-cols-1 ">
                    <x-payment
                        img="images/bank-btn.svg"
                        borderActive
                        bankTitle="Bank Tabungan Negara (BTN)"
                        virtualNumber="2703200223232"
                        nominal="{{$user->examPayments->payment->amount}}"
                    >

                        <x-group class="flex-1 gap-x-1">

                            <x-button
                                x-on:click="atmModalBTN = !atmModalBTN"
                                class="w-10 h-10 p-8 bg-transparent border border-primary"
                            >
                                <x-stack>
                                    <div class="mx-auto">
                                        <i class="text-xl ph ph-credit-card text-primary"></i>
                                    </div>
                                    <span class="text-primary">ATM</span>
                                </x-stack>
                            </x-button>

                            <x-button
                                x-on:click="tellerModalBTN = !tellerModalBTN"
                                class="w-10 h-10 p-8 bg-transparent border border-primary"
                            >
                                <x-stack>
                                    <div class="mx-auto">
                                        <i class="text-xl ph ph-headset text-primary"></i>
                                    </div>
                                    <span class="text-primary">Teller</span>
                                </x-stack>
                            </x-button>

                            <x-button
                                x-on:click="mbankModalBTN = !mbankModalBTN"
                                class="w-10 h-10 p-8 bg-transparent border border-primary"
                            >
                                <x-stack>
                                    <div class="mx-auto">
                                        <i class="text-xl ph ph-device-mobile text-primary"></i>
                                    </div>
                                    <span class="text-primary">Mobile</span>
                                </x-stack>
                            </x-button>

                        </x-group>

                    </x-payment>
                    <x-payment
                        img="images/bank-mandiri.svg"
                        bankTitle="Bank Mandiri"
                        virtualNumber="Belum Tersedia"
                        borderActive
                        nominal="-"
                    >

                        <x-group class="gap-x-1">

                            <x-button
                                x-on:click="atmModalMandiri = !atmModalMandiri"
                                class="w-12 h-12 p-8 bg-transparent border border-primary"
                            >
                                <x-stack>
                                    <div class="mx-auto">
                                        <i class="text-xl ph ph-credit-card text-primary"></i>
                                    </div>
                                    <span class="text-primary">ATM</span>
                                </x-stack>
                            </x-button>

                            <x-button
                                x-on:click="tellerModalMandiri = !tellerModalMandiri"
                                class="w-12 h-12 p-8 bg-transparent border border-primary"
                            >
                                <x-stack>
                                    <div class="mx-auto">
                                        <i class="text-xl ph ph-headset text-primary"></i>
                                    </div>
                                    <span class="text-primary">Teller</span>
                                </x-stack>
                            </x-button>

                            <x-button
                                x-on:click="mbankModalMandiri = !mbankModalMandiri"
                                class="w-12 h-12 p-8 bg-transparent border border-primary"
                            >
                                <x-stack>
                                    <div class="mx-auto">
                                        <i class="text-xl ph ph-device-mobile text-primary"></i>
                                    </div>
                                    <span class="text-primary">Mobile</span>
                                </x-stack>
                            </x-button>

                        </x-group>
                    </x-payment>
                </x-grid>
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
                                pmb.ith.ac.id.
                            </li>
                        </ol>
                        <ol
                            class="list-decimal"
                            start="7"
                        >
                            <li>Pastikan Data sudah benar, kemudian pilih Benar. Cetak Resi.</li>
                            <li>Transaksi Selesai.</li>
                            <li>Simpan Struk Pembayaran.</li>
                            <li>Silahkan Tunggu 10 - 20 Menit Untuk Sistem Memverifikasi Pembayaran
                                Anda.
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
                            <li>Silahkan Tunggu 10 - 20 Menit Untuk Sistem Memverifikasi Pembayaran
                                Anda.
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
                                pmb.ith.ac.id.</li>
                        </ol>
                        <ol
                            class="list-decimal"
                            start="7"
                        >
                            <li>Input amount (biaya) yang akan dibayarkan, PIN m-Banking, dan
                                m-token yang
                                dikirimkan melalui sms lalu kirim.</li>
                            <li>Transaksi Sukses! simpan struk sebagai bukti pembayaran.</li>
                            <li>Silahkan Tunggu 10 - 20 Menit Untuk Sistem Memverifikasi Pembayaran
                                Anda.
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
                                pmb.ith.ac.id.
                            </li>
                        </ol>
                        <ol
                            class="list-decimal"
                            start="7"
                        >
                            <li>Pastikan Data sudah benar, kemudian pilih Benar. Cetak Resi.</li>
                            <li>Transaksi Selesai.</li>
                            <li>Simpan Struk Pembayaran.</li>
                            <li>Silahkan Tunggu 10 - 20 Menit Untuk Sistem Memverifikasi Pembayaran
                                Anda.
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
                            <li>Silahkan Tunggu 10 - 20 Menit Untuk Sistem Memverifikasi Pembayaran
                                Anda.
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
                                pmb.ith.ac.id.</li>
                        </ol>
                        <ol
                            class="list-decimal"
                            start="7"
                        >
                            <li>Input amount (biaya) yang akan dibayarkan, PIN m-Banking, dan
                                m-token yang
                                dikirimkan melalui sms lalu kirim.</li>
                            <li>Transaksi Sukses! simpan struk sebagai bukti pembayaran.</li>
                            <li>Silahkan Tunggu 10 - 20 Menit Untuk Sistem Memverifikasi Pembayaran
                                Anda.
                            </li>
                        </ol>
                    </x-grid>

                </x-stack>
            </x-base-modal>
        </x-stack>
    </x-stack>
</x-user.participant-sm>
