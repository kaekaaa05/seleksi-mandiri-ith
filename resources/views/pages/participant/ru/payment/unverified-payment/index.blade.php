<x-user.participant-ru x-data="{
    sanggahModal: false,
    toggleSanggahModal() {
        this.sanggahModal = !this.sanggahModal
    }
}">
    <x-stack class="panel-root">

        <x-page-title text="Pembayaran UKT" />

        <x-stack class="w-full gap-y-2">
            {{-- <x-page-label
                text="Batas waktu untuk melengkapi data dan pembayaran UKT awal adalah
                28 Januari  2025."
            >
            </x-page-label> --}}
        </x-stack>

        <x-box-wrapper class="w-full p-8">

            <x-stack class="gap-y-7">

                <x-group class="gap-x-5">
                    <i class="mb-auto text-5xl ph ph-check text-success-200"></i>

                    <x-stack class="flex-1 gap-y-2">

                        <span class="text-4xl text-success-200">Data Kamu Terverifikasi</span>
                        <span class="text-xl font-bold">Feedback Admin : </span>
                        <span class="text-xl text-gray-400">
                            {{ $user->documents->feedback }}
                        </span>

                    </x-stack>
                </x-group>

                <div class="h-[1px] w-full bg-gray-400"></div>

                @if ($user->tuition)
                    <x-stack class="gap-y-1">
                        <span class="text-lg md:text-xl">
                            Besaran Nilai Uang Kuliah Tunggal Anda yang Telah
                            Ditentukan oleh Tim Verifikasi Berkas adalah:
                            {{ $user->tuition->payment->amount }}.
                        </span>
                        @if ($user->tuition->is_disprove)
                            <span class="text-lg md:text-xl">
                                Untuk informasi proses sanggah UKT, silahkan hubungi kontak berikut:
                                089601757616
                            </span>

                            <span class="text-lg md:text-xl">
                                Anda termasuk dalam kategori Camaba dengan status sanggah <b>{{ $tuition_type }}</b>
                            </span>
                        @endif
                    </x-stack>
                    <!-- <x-stack class="gap-y-1">
                        <span class="text-lg md:text-xl">
                            Tunggu informasi terkait pembayaran UKT
                        </span>
                        <span class="text-xl font-bold"></span>
                    </x-stack> -->
                    {{-- <x-box
                        class="relative w-full p-3 transition-transform rounded-md md:rounded-xl bg-primary-100 text-white-fix hover:lg:scale-105"
                    >
                        <span
                            class="absolute rounded-full opacity-75 size-3 md:size-6 animate-ping -top-1 -right-1 md:-top-2 md:-right-2 bg-warning-100"
                        ></span>
                        <span
                            class="absolute rounded-full size-3 md:size-6 -top-1 -right-1 md:-top-2 md:-right-2 bg-warning-100"
                        ></span>
                        <x-group class="items-center w-full gap-3 select-none">
                            <i class="text-2xl ph ph-info md:text-4xl"></i>
                            <span class="flex-1 text-start md:text-lg">
                                Pembayaran UKT akan dibuka pada <b>15 - 22 Juli 2024</b>
                            </span>
                        </x-group>
                    </x-box> --}}
                @else
                    <x-stack class="gap-y-1">
                        <span class="text-lg md:text-xl">
                            Besaran Nilai Uang Kuliah Tunggal Anda belum Ditentukan oleh Tim
                            Verifikasi
                        </span>
                        <span class="text-xl font-bold"></span>
                    </x-stack>
                @endif

                <x-group class="w-full md:[&>*]:flex-1 gap-3">
                    <x-button
                        x-on:click="navigate('{{ route('participant.ru.payment.payment-selection') }}')"
                        class="w-full"
                    >
                        Bayar Uang Kuliah Tunggal
                    </x-button>

                    <x-button
                        class="w-full gap-1 px-3 bg-transparent border border-primary text-primary hover:bg-primary hover:text-surface-100"
                        x-on:click="$wire.checkPayment()"
                    >
                        <i class="ph ph-arrows-counter-clockwise"></i>
                        <span class="flex-1">Refresh Status Pembayaran</span>
                    </x-button>
                    <x-button
                        x-bind:disabled="{{ isset($user->tuition) && ($user->tuition->is_disprove || !$isInDisprovePeriod) }}"
                        x-on:click="toggleSanggahModal()"
                        class="w-full"
                    >
                        Sanggah UKT
                    </x-button>
                </x-group>
            </x-stack>
        </x-box-wrapper>

        <x-box-wrapper class="w-full p-8">
            <x-stack class="gap-y-3">
                <span class="text-2xl font-semibold text-primary md:text-3xl">
                    Akun Pembayaran
                </span>
                <span class="text-gray-400">
                    Akun Anda akan muncul ketika sudah
                    melakukan pembayaran UKT Awal
                </span>
                <x-stack class="w-full gap-y-1">
                    <x-record label="Status Pembayaran">
                        <span
                            class="font-bold text-danger-200">{{ isset($user->tuition) && $user->tuition->getStatusAndDisproveAttribute() ? ($user->tuition->is_disprove ? 'Nominal UKT disanggah' : $user->tuition->status) : 'Silahkan tunggu beberapa saat untuk Admin/Operator untuk mengisi nominal UKT Anda!' }}</span>
                    </x-record>
                    <x-record label="Bank Pembayaran">
                        BTN
                    </x-record>
                    <x-record label="Virtual Account">
                        {{-- hapus is_snbt kalau sk sudah turun untuk ukt snbt turun --}}
                        {{ isset($user->tuition) && !$user->tuition->is_disprove && $isInTuitionPaymentPeriod ? $user->tuition->va_btn : '-' }}
                    </x-record>
                    <x-record label="Nomor Induk Mahasiswa (NIM)">
                        -
                    </x-record>

                </x-stack>

                <!-- <x-stack class="w-full gap-y-1">
                    <span class="font-bold ">
                        Informasi Akun
                    </span>
                    <x-record label="Username : ">
                        -
                    </x-record>
                    <x-record label="Password : ">
                        -
                    </x-record>
                </x-stack> -->

            </x-stack>
        </x-box-wrapper>
    </x-stack>

    <x-base-modal
        title="Ubah Data"
        titleClass="bg-danger-100"
        model="sanggahModal"
    >
        <x-stack
            x-data="{
                checked: false,
            }"
            class="w-full p-3 gap-y-2 md:px-10"
        >

            <x-group class="w-full gap-x-3">
                <div class="flex mb-auto rounded-full bg-danger-100">
                    <i class="p-1 text-5xl text-white ph ph-warning-circle"></i>
                </div>
                <x-stack>
                    <span class="text-2xl text-danger-100">Konfirmasi Sanggah UKT</span>
                </x-stack>
            </x-group>

            <x-group class="w-full gap-x-2">
                <div>
                    <x-input.checkbox
                        x-model="checked"
                        label="Dengan mencentang kotak ini, saya menyatakan bahwa saya telah mengajukan sanggah terhadap biaya UKT."
                    />
                </div>

            </x-group>

            <x-group
                justify="end"
                class="w-full gap-x-3"
            >
                <x-button
                    x-on:click="close()"
                    class="bg-transparent border text-danger-100 border-danger-100 hover:bg-danger-100 hover:text-white-fix"
                >
                    Batal
                </x-button>

                <x-button
                    x-on:click="() => {
                        $wire.disproveTuition()
                        close()
                    }"
                    x-bind:disabled="!checked"
                >
                    Submit
                </x-button>

            </x-group>

        </x-stack>
    </x-base-modal>
</x-user.participant-ru>
