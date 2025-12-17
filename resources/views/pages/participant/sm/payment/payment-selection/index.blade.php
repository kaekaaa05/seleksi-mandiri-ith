<x-user.participant-sm :user="$user" x-data="{ atmModalBTN: false, tellerModalBTN: false, mbankModalBTN: false, atmModalMandiri: false, tellerModalMandiri: false, mbankModalMandiri: false }">

    <x-slot name="header">
        <x-group class="space-x-3">
            <a
                href="{{ route('participant.ru.payment') }}"
                wire:navigate
                class="hover:text-primary"
            >
                Pembayaran UKT
            </a>
            <span>/</span>
            <span class="font-bold text-accent">
                Bayar Uang Kuliah Tanggal
            </span>
        </x-group>
    </x-slot>


    <x-stack class="panel-root">

        <x-page-title text="Bayar Uang Kuliah Tunggal" />

        <x-page-label
            text="Jangan lupa untuk menekan tombol “Refresh Status Pembayaran” setelah melakukan pembayaran. "
        />
        <x-page-label
            text='Jika Anda sudah melakukan pambayaran tetapi data belum terperbaharui, silahkan tunggu beberapa saat lagi kemudian tekan kembali tombol "Refresh Status Pembayaran".'
        />

        <x-box-wrapper class="px-3 py-4 md:px-7">
            <x-stack class="gap-y-3">
                <x-group class="justify-between w-full">
                    <span class="text-3xl font-semibold text-primary">
                        Opsi Pembayaran
                    </span>
                    <x-button
                        class="p-2"
                        x-on:click="$wire.checkPayment()"
                    >
                        <x-group class="gap-x-1">
                            <i class="ph ph-arrows-counter-clockwise"></i>
                            <span>Refresh Status Pembayaran</span>
                        </x-group>
                    </x-button>
                </x-group>

                <span class="text-xl text-gray-400">
                    Bayarlah dengan menggunakan salah satu
                    Virtual Account di bawah. Setelah membayar, kamu akan mendapatkan akun
                    Single-Sign-On (SSO) kampus.
                </span>

                <x-grid class="w-full grid-cols-2 gap-3 max-md:grid-cols-1 ">
                    <x-payment
                        img="images/bank-btn.svg"
                        bankTitle="Bank Tabungan Negara (BTN)"
                        virtualNumber="{{ $isInTuitionPaymentPeriod ? $user->tuition->va_btn ?? 'Belum ditentukan' : 'Tidak dalam masa pembayaran' }}"
                        status="1"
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
                        disabled
                    >
                        <x-group class="gap-x-1">
                            <x-button
                                disabled
                                x-on:click="atmModalMandiri = !atmModalMandiri"
                                class="w-12 h-12 p-8 bg-transparent border text-primary"
                            >
                                <x-stack>
                                    <div class="mx-auto">
                                        <i class="text-xl ph ph-credit-card"></i>
                                    </div>
                                    <span>ATM</span>
                                </x-stack>
                            </x-button>

                            <x-button
                                disabled
                                x-on:click="tellerModalMandiri = !tellerModalMandiri"
                                class="w-12 h-12 p-8 bg-transparent border text-primary border-primary"
                            >
                                <x-stack>
                                    <div class="mx-auto">
                                        <i class="text-xl ph ph-headset "></i>
                                    </div>
                                    <span>Teller</span>
                                </x-stack>
                            </x-button>

                            <x-button
                                disabled
                                x-on:click="mbankModalMandiri = !mbankModalMandiri"
                                class="w-12 h-12 p-8 bg-transparent border border-primary text-primary"
                            >
                                <x-stack>
                                    {{-- <div class="flex mx-auto"> --}}
                                    <div class="mx-auto">
                                        <i class="text-xl ph ph-device-mobile"></i>
                                    </div>
                                    <span>Mobile</span>
                                </x-stack>
                            </x-button>
                        </x-group>
                    </x-payment>
                </x-grid>
            </x-stack>
        </x-box-wrapper>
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
                    <li>Masukkan No VA dari Kode Virtual Account(VA) dari website pmb.ith.ac.id.
                    </li>
                </ol>
                <ol
                    class="list-decimal"
                    start="7"
                >
                    <li>Pastikan Data sudah benar, kemudian pilih Benar. Cetak Resi.</li>
                    <li>Transaksi Selesai.</li>
                    <li>Simpan Struk Pembayaran.</li>
                    <li>Silahkan Tunggu 10 - 20 Menit Untuk Sistem Memverifikasi Pembayaran Anda.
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
            <x-grid class="w-full grid-cols-2 p-5 mx-5 gap-x-3 max-md:grid max-md:grid-cols-1">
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
                    <li>Silahkan Tunggu 10 - 20 Menit Untuk Sistem Memverifikasi Pembayaran Anda.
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
            <x-grid class="w-full grid-cols-2 p-5 mx-5 gap-x-8 max-md:grid max-md:grid-cols-1">
                <ol class="list-decimal">
                    <li>Masuk ke aplikasi Mobile Banking Bank BTN, kemudian “Login“ ke m-Banking
                        BTN.</li>
                    <li>Pada menu utama, pilih menu PEMBAYARAN.</li>
                    <li>Pilih Menu Virtual Account.</li>
                    <li>Isikan nomor Kode Virtual Account(VA) dari pada website pmb.ith.ac.id.</li>
                </ol>
                <ol
                    class="list-decimal"
                    start="7"
                >
                    <li>Input amount (biaya) yang akan dibayarkan, PIN m-Banking, dan m-token yang
                        dikirimkan melalui sms lalu kirim.</li>
                    <li>Transaksi Sukses! simpan struk sebagai bukti pembayaran.</li>
                    <li>Silahkan Tunggu 10 - 20 Menit Untuk Sistem Memverifikasi Pembayaran Anda.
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
                    <li>Masukkan No VA dari Kode Virtual Account(VA) dari website pmb.ith.ac.id.
                    </li>
                </ol>
                <ol
                    class="list-decimal"
                    start="7"
                >
                    <li>Pastikan Data sudah benar, kemudian pilih Benar. Cetak Resi.</li>
                    <li>Transaksi Selesai.</li>
                    <li>Simpan Struk Pembayaran.</li>
                    <li>Silahkan Tunggu 10 - 20 Menit Untuk Sistem Memverifikasi Pembayaran Anda.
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
            <x-grid class="w-full grid-cols-2 p-5 mx-5 gap-x-3 max-md:grid max-md:grid-cols-1">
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
                    <li>Silahkan Tunggu 10 - 20 Menit Untuk Sistem Memverifikasi Pembayaran Anda.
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
                    <span class="text-2xl text-info-100">Melalui ATM Bank Mandiri</span>
                </x-stack>
            </x-group>
            <x-grid class="w-full grid-cols-2 p-5 mx-5 gap-x-8 max-md:grid max-md:grid-cols-1">
                <ol class="list-decimal">
                    <li>Masuk ke aplikasi Mobile Banking Bank Mandiri, kemudian “Login“ ke m-Banking
                        Mandiri.</li>
                    <li>Pada menu utama, pilih menu PEMBAYARAN.</li>
                    <li>Pilih Menu Virtual Account.</li>
                    <li>Isikan nomor Kode Virtual Account(VA) dari pada website pmb.ith.ac.id.</li>
                </ol>
                <ol
                    class="list-decimal"
                    start="7"
                >
                    <li>Input amount (biaya) yang akan dibayarkan, PIN m-Banking, dan m-token yang
                        dikirimkan melalui sms lalu kirim.</li>
                    <li>Transaksi Sukses! simpan struk sebagai bukti pembayaran.</li>
                    <li>Silahkan Tunggu 10 - 20 Menit Untuk Sistem Memverifikasi Pembayaran Anda.
                    </li>
                </ol>
            </x-grid>

        </x-stack>
    </x-base-modal>

</x-user.participant-sm>
