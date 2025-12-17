<x-user.admin x-data="{
    acceptDataModal: false,
    declineDataModal: false,
    toggleAccept() {
        this.acceptDataModal = true;
    },
    toggleDecline() {
        this.declineDataModal = true;
    },
    candidateTuitionCategory: '{{ $candidate->tuition ? $candidate->tuition->payment->id : '' }}',
    candidateShirtSize: '{{ $candidateShirtSize }}',
    disproveCategory: '{{ $disproveCategoryValue }}',
    automateTuitionCategory: false,
    feedback: '',
}">
    <x-slot name="header">
        <x-group class="space-x-2 [&>*]:select-none">
            <a
                class="hover:text-primary"
                href="{{ route('admin.verifications') }}"
                wire:navigate
            >
                Verifikasi Data
            </a>
            <span>
                /
            </span>
            <span class="font-bold text-accent">
                Detail Data Peserta
            </span>
        </x-group>
    </x-slot>

    <x-stack class="panel-root">
        <x-box-wrapper class="section-box">
            <x-group class="justify-between w-full md:gap-3">
                <x-text class="text-2xl font-semibold text-primary md:text-3xl">
                    Detail Data Peserta
                </x-text>

                <x-status.document :statusOf="$candidate" />
            </x-group>
        </x-box-wrapper>

        <x-box-wrapper class="section-box">
            <x-stack class="w-full space-y-6">
                <x-text class="text-xl font-bold text-primary md:text-2xl">
                    Kelengkapan Peserta
                </x-text>

                <x-grid class="w-full gap-4 md:grid-cols-2 md:gap-8">
                    <x-input.file
                        label="Foto Rumah Tampak Depan"
                        placeholder="Foto Rumah Tampak Depan"
                        required
                        viewable
                        viewonly
                        :fileName="$photoFrontOfHouse"
                        :disabled="!$photoFrontOfHouse"
                    />
                    <x-input.file
                        label="Foto Ruang Tamu"
                        placeholder="Foto Ruang Tamu"
                        required
                        viewable
                        viewonly
                        :fileName="$photoLivingRoom"
                        :disabled="!$photoLivingRoom"
                    />
                    <x-input.file
                        label="Foto Ruang Tengah atau Ruang Keluarga"
                        placeholder="Foto Ruang Tengah atau Ruang Keluarga"
                        required
                        viewable
                        viewonly
                        :fileName="$photoSittingRoom"
                        :disabled="!$photoSittingRoom"
                    />
                    <x-input.file
                        label="Foto Ruang Dapur"
                        placeholder="Foto Ruang Dapur"
                        required
                        viewable
                        viewonly
                        :fileName="$photoKitchen"
                        :disabled="!$photoKitchen"
                    />
                    <x-input.file
                        label="Dokumen Pendapatan Orang Tua"
                        placeholder="Dokumen Pendapatan Orang Tua"
                        required
                        viewable
                        viewonly
                        :fileName="$parentsIncomeDocument"
                        :disabled="!$parentsIncomeDocument"
                    />
                    <x-input.file
                        label="Kartu Keluarga"
                        placeholder="Kartu Keluarga"
                        required
                        viewable
                        viewonly
                        :fileName="$photoFamilyCard"
                        :disabled="!$photoFamilyCard"
                    />
                    <x-input.file
                        label="Foto Rekening Tagihan Listrik"
                        placeholder="Foto Rekening Tagihan Listrik"
                        required
                        viewable
                        viewonly
                        :fileName="$electricityBill"
                        :disabled="!$electricityBill"
                    />

                </x-grid>

                <x-group class="justify-between w-full md:pt-8">
                    <x-button
                        class="px-4 bg-transparent border rounded-lg text-primary border-primary hover:bg-primary hover:text-white-fix"
                        x-on:click="navigate('{{ route('admin.verifications.detail.kinship', ['userID' => $userID]) }}')"
                    >
                        Kembali
                    </x-button>
                    <x-group class="space-x-3 w-fit">
                        @if (isset($candidate->documents) && $candidate->documents->status == 'pending')
                            <x-button
                                x-on:click="declineDataModal = !declineDataModal"
                                class="bg-transparent border border-danger-200 text-danger-200 hover:bg-danger-200 hover:text-white-fix"
                            >
                                Tolak
                            </x-button>

                            <x-button x-on:click="acceptDataModal = !acceptDataModal">
                                Selanjutnya
                            </x-button>
                        @elseif (isset($candidate->documents) && $candidate->documents->status == 'approved')
                            <x-button
                                x-on:click="declineDataModal = !declineDataModal"
                                class="bg-transparent border border-danger-200 text-danger-200 hover:bg-danger-200 hover:text-white-fix"
                            >
                                Tolak
                            </x-button>
                            <x-button
                                x-on:click="acceptDataModal = !acceptDataModal"
                                :disabled="true"
                            >
                                Selanjutnya
                            </x-button>
                        @elseif (isset($candidate->documents) && $candidate->documents->status == 'rejected')
                            <x-button
                                x-on:click="declineDataModal = !declineDataModal"
                                class="bg-transparent border border-danger-200 text-danger-200 hover:bg-danger-200 hover:text-white-fix"
                                :disabled="true"
                            >
                                Tolak
                            </x-button>
                            <x-button x-on:click="acceptDataModal = !acceptDataModal">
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

        <x-box-wrapper class="section-box">
            <form
                class="w-full"
                x-on:submit.prevent="() => {
                    if (candidateTuitionCategory)
                        $wire.setTuitionCategory(candidateTuitionCategory)
                }"
            >
                <x-stack class="w-full gap-4 md:gap-8">
                    <x-text class="text-2xl font-bold text-primary md:text-3xl">
                        Uang Kuliah Tunggal
                    </x-text>

                    <x-select
                        label="Golongan Uang Kuliah Tunggal"
                        x-model="candidateTuitionCategory"
                        :data="Options::tuitionCategories()"
                    />

                    <x-group class="justify-end w-full">
                        <x-button
                            type="submit"
                            x-bind:disabled="!candidateTuitionCategory"
                        >
                            Selesai
                        </x-button>
                    </x-group>
                </x-stack>
            </form>
        </x-box-wrapper>
        @if (
            $disproveCategoryValue == true ||
                ($disproveCategoryValue == false && $disproveCategoryValue !== null))
            <x-box-wrapper class="section-box">
                <form
                    class="w-full"
                    x-on:submit.prevent="() => {
                    $wire.changeDisproveCategory(disproveCategory)
                }"
                >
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

                </form>
            </x-box-wrapper>
        @endif
        @if (isset($candidate->tuition) &&
                $candidate->tuition->getRawOriginal('status') == 'paid' &&
                isset($candidate->student))
            <x-box-wrapper class="section-box">
                <form
                    class="w-full"
                    x-on:submit.prevent="() => {
                    if (candidateShirtSize)
                        $wire.setAlmamaterSize(candidateShirtSize)
                }"
                >
                    <x-stack class="w-full gap-4 md:gap-8">
                        <x-text class="text-2xl font-bold text-primary md:text-3xl">
                            Ukuran Jas Almamater
                        </x-text>

                        <x-select
                            label="Ukuran Jas Almamater"
                            x-model="candidateShirtSize"
                            :data="Options::shirtSize()"
                        />

                        <x-group class="justify-end w-full">
                            <x-button
                                type="submit"
                            >
                                Selesai
                            </x-button>
                        </x-group>
                    </x-stack>
                </form>
            </x-box-wrapper>
        @endif
    </x-stack>

    <x-modal.form
        title="Terima Verifikasi Data"
        titleClass="bg-info-100"
        :buttonClass="[
            'cancel' => 'hover:bg-info-200 text-info border border-info',
            'submit' => 'bg-info-100 hover:bg-info-200',
        ]"
        model="acceptDataModal"
        x-on:submit.prevent="() => {
            $wire.verifyCandidateDocument(feedback, automateTuitionCategory)
            close()
        }"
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

        <x-stack
            class="w-full md:[&>*]:max-w-lg"
            x-show="automateTuitionCategory"
        >
            <span class="text-sm text-danger-100">*Penentuan Golongan UKT diatas ditentukan
                berdasarkan profesi dan gaji orang tua secara otomatis</span>
        </x-stack>

    </x-modal.form>

    <x-modal.form
        title="Tolak Verifikasi Data"
        titleClass="bg-danger-100"
        :buttonClass="[
            'cancel' => 'hover:bg-danger-200 text-danger border border-danger',
            'submit' => 'bg-danger-100 hover:bg-danger-200',
        ]"
        model="declineDataModal"
        x-on:submit.prevent="() => {
            $wire.rejectCandidateDocument(feedback)
            close()
        }"
    >
        <x-input.textarea
            label="Berikan feedback penolakan verifikasi data"
            placeholder="Mis. Foto Rumah bagian depannya kurang kelihatan"
            required
            x-model="feedback"
        />
    </x-modal.form>
</x-user.admin>
