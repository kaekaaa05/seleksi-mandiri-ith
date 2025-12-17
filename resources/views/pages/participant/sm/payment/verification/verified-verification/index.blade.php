<x-user.participant-sm :user="auth()->user()">
    <x-stack class="w-full gap-y-5">

        <x-group
            class="w-full"
            justify="between"
        >
            <x-page-title text="Pembayaran UKT" />
            <x-page-label
                class="w-fit bg-success-300 text-black/60"
                text="Lulus"
            />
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
                                Anda termasuk dalam kategori Camaba dengan status sanggah
                                <b>{{ $tuition_type }}</b>
                            </span>
                        @endif
                    </x-stack>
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
                        x-on:click="navigate('{{ route('participant.sm.payment.payment-selection') }}')"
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
                        x-bind:disabled="true"
                        x-on:click="toggleSanggahModal()"
                        class="w-full"
                    >
                        Sanggah UKT
                    </x-button>
                </x-group>
            </x-stack>
        </x-box-wrapper>

        <x-box-wrapper class="w-full p-8">

            <form>

                <x-stack class="gap-y-3">

                    <span class="text-3xl font-semibold text-primary">
                        Akun Pembayaran
                    </span>
                    <span class="text-gray-400">
                        Akun Anda akan muncul ketika sudah
                        melakukan pembayaran UKT Awal
                    </span>

                    <x-stack class="w-full gap-y-1">
                        <x-record label="Status Pembayaran">
                            <span
                                class="font-bold {{isset($user->tuition) && $user->tuition->getRawOriginal('status') == 'paid' ? 'text-success-200' : 'text-danger-200'}}">
                                {{ isset($user->tuition) && $user->tuition->getStatusAndDisproveAttribute() ? ($user->tuition->is_disprove ? 'Nominal UKT disanggah' : $user->tuition->status) : 'Silahkan tunggu beberapa saat untuk Admin/Operator untuk mengisi nominal UKT Anda!' }}
                                </span>
                        </x-record>
                        <x-record label="Bank Pembayaran">
                            Bank Tabungan Negara (BTN)
                        </x-record>
                        <x-record label="Virtual Account">
                            {{-- hapus is_snbt kalau sk sudah turun untuk ukt snbt turun --}}
                            {{ isset($user->tuition) && !$user->tuition->is_disprove ? $user->tuition->va_btn : '' }}
                        </x-record>
                        <x-record label="Nomor Induk Mahasiswa (NIM)">
                            {{ $user->student->std_iden_number ?? '-' }}
                        </x-record>

                    </x-stack>

                </x-stack>
            </form>
        </x-box-wrapper>
        @if (isset($user->tuition) &&
                $user->tuition->getRawOriginal('status') == 'paid' &&
                isset($user->student))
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
                            :disabled="$user->student->almamater_size"
                            :data="Options::shirtSize()"
                        />
                        <x-group class="justify-end w-full">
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
        @endif
    </x-stack>

</x-user.participant-sm>
