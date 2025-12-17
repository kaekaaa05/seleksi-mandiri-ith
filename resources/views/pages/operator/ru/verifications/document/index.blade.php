<x-user.operator-ru x-data="{
    confirmModal: false,
    rejectModal: false,
    candidateTuitionCategory: '{{ $candidate->tuition ? $candidate->tuition->payment->id : '' }}',
    disproveCategory: '{{$disproveCategoryValue}}',
    automateTuitionCategory: false
}">
    <x-slot name="header">
        <x-group class="space-x-3">
            <a
                href="{{ route('operator.ru.verifications') }}"
                wire:navigate
                class="hover:text-primary"
            >
                Verifikasi Data
            </a>
            <span>/</span>
            <span class="font-bold text-accent">
                Detail Data Peserta
            </span>
        </x-group>
    </x-slot>

    <x-stack class="panel-root">
        <x-box-wrapper class="section-box">
            <x-group class="justify-between w-full md:gap-3">
                <span class="text-2xl font-semibold text-primary md:text-3xl">
                    Detail Data Peserta
                </span>
                <x-status.document :statusOf="$candidate" />
            </x-group>
        </x-box-wrapper>

        <x-box-wrapper class="section-box">

            <x-stack class="w-full gap-y-5">

                <span class="text-3xl font-semibold text-primary">
                    Kelengkapan Dokumen
                </span>

                <x-grid class="w-full gap-5 md:grid-cols-2">
                    <x-input.file
                        viewable
                        viewonly
                        required
                        label="Foto Rumah Tampak Depan"
                        placeholder="Foto Rumah Tampak Depan"
                        :fileName="$photoFrontOfHouse"
                        :disabled="!$photoFrontOfHouse"
                    />
                    <x-input.file
                        viewable
                        viewonly
                        required
                        placeholder="Foto Ruang Tamu"
                        label="Foto Ruang Tamu"
                        :fileName="$photoLivingRoom"
                        :disabled="!$photoLivingRoom"
                    />
                    <x-input.file
                        viewable
                        viewonly
                        required
                        placeholder="Foto Ruang Tengah Atau Ruang Keluarga"
                        label="Foto Ruang Tengah atau Ruang Keluarga"
                        :fileName="$photoFamilyRoom"
                        :disabled="!$photoFamilyRoom"
                    />
                    <x-input.file
                        viewable
                        viewonly
                        required
                        placeholder="Foto Ruang Dapur"
                        label="Foto Ruang Dapur"
                        :fileName="$photoKitchen"
                        :disabled="!$photoKitchen"
                    />
                    <x-input.file
                        viewable
                        viewonly
                        required
                        placeholder="Dokumen Pendapatan Orang Tua"
                        label="Dokumen Pendapatan Orang Tua"
                        :fileName="$parentsIncomeDocument"
                        :disabled="!$parentsIncomeDocument"
                    />
                    <x-input.file
                        viewable
                        viewonly
                        required
                        placeholder="Kartu Keluarga"
                        label="Kartu Keluarga"
                        :fileName="$photoFamilyCard"
                        :disabled="!$photoFamilyCard"
                    />
                    <x-input.file
                        viewable
                        viewonly
                        required
                        placeholder="Foto Rekening Tagihan Listrik"
                        label="Foto Rekening Tagihan Listrik"
                        :fileName="$electricityBill"
                        :disabled="!$electricityBill"
                    />
                </x-grid>

                <x-group class="justify-between w-full gap-3">
                    @php
                        $prevRoute = route('operator.ru.verifications.kinship', ['id' => $id]);
                    @endphp
                    <x-button
                        x-on:click="navigate('{{ $prevRoute }}')"
                        class="bg-transparent border border-primary"
                    >
                        <span class="text-primary">Kembali</span>
                    </x-button>

                    <x-group class="space-x-3 w-fit">
                        @if (isset($candidate->documents) && $candidate->documents->status == 'pending')
                            <x-button
                                x-on:click="rejectModal = !rejectModal"
                                class="bg-transparent border border-danger-200 text-danger-200 hover:bg-danger-200 hover:text-white-fix"
                            >
                                Tolak
                            </x-button>

                            <x-button x-on:click="confirmModal = !confirmModal">
                                Selanjutnya
                            </x-button>
                        @elseif (isset($candidate->documents) && $candidate->documents->status == 'approved')
                            <x-button
                                x-on:click="rejectModal = !rejectModal"
                                class="bg-transparent border border-danger-200 text-danger-200 hover:bg-danger-200 hover:text-white-fix"
                            >
                                Tolak
                            </x-button>
                            <x-button
                                x-on:click="confirmModal = !confirmModal"
                                :disabled="true"
                            >
                                Selanjutnya
                            </x-button>
                        @elseif (isset($candidate->documents) && $candidate->documents->status == 'rejected')
                            <x-button
                                x-on:click="rejectModal = !rejectModal"
                                class="bg-transparent border border-danger-200 text-danger-200 hover:bg-danger-200 hover:text-white-fix"
                                :disabled="true"
                            >
                                Tolak
                            </x-button>
                            <x-button x-on:click="confirmModal = !confirmModal">
                                Selanjutnya
                            </x-button>
                        @else
                            <x-box
                                class="px-3 py-2 italic rounded-lg select-none bg-danger-100 text-white-fix"
                            >
                                Peserta Belum Mengunggah Berkas
                            </x-box>
                        @endif
                    </x-group>
                </x-group>
            </x-stack>
        </x-box-wrapper>

        <form
            class="w-full"
            x-on:submit.prevent="() => {
                if (candidateTuitionCategory !== '')
                    $wire.setTuitionCategory(candidateTuitionCategory)
            }"
        >
            <x-box-wrapper class="w-full px-5 py-6 md:px-12 md:py-8 md:rounded-xl">

                <x-stack class="w-full gap-y-3">
                    <span class="text-2xl font-semibold text-primary">Uang Kuliah Tunggal</span>

                    <x-select
                        label="Golongan Uang Kuliah Tunggal"
                        x-model="candidateTuitionCategory"
                        :data="$tuitionCategory"
                    />
                </x-stack>

                <x-group class="justify-end my-5">
                    <x-button
                        x-bind:disabled="!candidateTuitionCategory"
                        type="submit"
                    >
                        Selesai
                    </x-button>
                </x-group>

            </x-box-wrapper>
        </form>
        @if($disproveCategoryValue == true || $disproveCategoryValue == false && $disproveCategoryValue !== null)
        <form
            class="w-full"
            x-on:submit.prevent="() => {
                $wire.changeDisproveCategory(disproveCategory)
            }"
        >
            <x-box-wrapper class="w-full px-5 py-6 md:px-12 md:py-8 md:rounded-xl">

                <x-stack class="w-full gap-y-3">
                    <span class="text-2xl font-semibold text-primary">Jenis Sanggah</span>

                    <x-select
                        label="Jenis Sanggah camaba Online/Offline"
                        x-model="disproveCategory"
                        :data="$disproveCategory"
                    />
                </x-stack>

                <x-group class="justify-end my-5">
                    <x-button
                        x-bind:disabled="disproveCategory == null"
                        type="submit"
                    >
                        Selesai
                    </x-button>
                </x-group>

            </x-box-wrapper>
        </form>
        @endif
    </x-stack>

    <x-base-modal
        title="Terima Verifikasi Data"
        titleClass="bg-info-100"
        model="confirmModal"
    >
        <x-stack
            x-data="{ checked: false, feedback: '' }"
            class="w-full p-3 gap-y-2"
        >
            <x-input.textarea
                label="Berikan feedback penerimaan verifikasi data"
                placeholder="Mis. Selamat, kamu lolos verifikasi data untuk masuk ITH."
                required
                x-model="feedback"
            />

            <x-input.checkbox
            label="Optional: Sekaligus tentukan golongan UKT Camaba ini menjadi {{ $tuitionRecommendation['name'] }}"
            x-model="automateTuitionCategory"
            />

            <x-stack class="w-full md:[&>*]:max-w-lg" x-show="automateTuitionCategory">
                <span class="text-danger-100 text-sm">*Penentuan Golongan UKT diatas ditentukan berdasarkan profesi dan gaji orang tua secara otomatis</span>
            </x-stack>

            <x-group class="justify-end w-full gap-x-3">

                <x-button
                    class="bg-transparent border text-info-100 border-info-100 hover:bg-info-100 hover:text-white-fix"
                    x-on:click="close()"
                >
                    Batal
                </x-button>

                <x-button
                    x-bind:disabled="feedback.length < 1"
                    x-on:click="() => {
                        $wire.verifyCandidateDocument(feedback, automateTuitionCategory)
                        close()
                    }"
                >
                    Konfirmasi
                </x-button>

            </x-group>

        </x-stack>

    </x-base-modal>

    <x-base-modal
        title="Tolak Verifikasi Data"
        titleClass="bg-danger-100"
        model="rejectModal"
    >
        <x-stack
            x-data="{ checked: false, feedback: '' }"
            class="w-full p-3 gap-y-2"
        >
            <x-input.textarea
                label="Berikan feedback penolakan verifikasi data"
                required
                placeholder="Mis. Foto Rumah bagian depannya kurang kelihatan"
                x-model="feedback"
            />

            <x-group class="justify-end w-full gap-x-3">
                <x-button
                    class="bg-transparent border text-danger-100 border-danger-100 hover:bg-danger-100 hover:text-white-fix"
                    x-on:click="close()"
                >
                    Batal
                </x-button>

                <x-button
                    class="bg-danger-100 text-white-fix"
                    x-bind:disabled="feedback.length < 1"
                    x-on:click="() => {
                        $wire.rejectCandidateDocument(feedback)
                        close()
                    }"
                >
                    Konfirmasi
                </x-button>

            </x-group>

        </x-stack>
    </x-base-modal>

</x-user.operator-ru>
