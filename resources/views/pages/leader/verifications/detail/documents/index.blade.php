<x-user.leader x-data="{
    acceptDataModal: false,
    declineDataModal: false,
    toggleAccept() {
        this.acceptDataModal = true;
    },
    toggleDecline() {
        this.declineDataModal = true;
    },
    candidateTuitionCategory: '{{ $candidate->tuition ? $candidate->tuition->payment->id : '' }}',
}">
    <x-slot name="header">
        <x-group class="space-x-2 [&>*]:select-none">
            <a
                class="hover:text-primary"
                href="{{ route('leader.verifications') }}"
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
                <x-text class="text-2xl font-bold text-primary md:text-3xl">
                    Detail Data Peserta
                </x-text>

                <x-box
                    class="w-full px-3 py-2 font-bold rounded-lg md:w-auto text-black-fix/60"
                    x-bind:class="'bg-warning-200'"
                >
                    {{ $documentStatus }}
                </x-box>
            </x-group>
        </x-box-wrapper>

        <x-box-wrapper class="section-box">
            <form
                class="w-full"
                {{-- x-on:submit.prevent="() => toggleAccept()" --}}
            >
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
                        />
                        <x-input.file
                            label="Foto Ruang Tamu"
                            placeholder="Foto Ruang Tamu"
                            required
                            viewable
                            viewonly
                            :fileName="$photoLivingRoom"
                        />
                        <x-input.file
                            label="Foto Ruang Tengah atau Ruang Keluarga"
                            placeholder="Foto Ruang Tengah atau Ruang Keluarga"
                            required
                            viewable
                            viewonly
                            :fileName="$photoSittingRoom"
                        />
                        <x-input.file
                            label="Foto Ruang Dapur"
                            placeholder="Foto Ruang Dapur"
                            required
                            viewable
                            viewonly
                            :fileName="$photoKitchen"
                        />
                        <x-input.file
                            label="Dokumen Pendapatan Orang Tua"
                            placeholder="Dokumen Pendapatan Orang Tua"
                            required
                            viewable
                            viewonly
                            :fileName="$parentsIncomeDocument"
                        />
                        <x-input.file
                            label="Kartu Keluarga"
                            placeholder="Kartu Keluarga"
                            required
                            viewable
                            viewonly
                            :fileName="$photoFamilyCard"
                        />
                        <x-input.file
                            label="Foto Rekening Tagihan Listrik"
                            placeholder="Foto Rekening Tagihan Listrik"
                            required
                            viewable
                            viewonly
                            :fileName="$electricityBill"
                        />

                    </x-grid>

                    <x-group class="justify-between w-full md:pt-8">
                        <x-button
                            class="px-4 bg-transparent border rounded-lg text-primary border-primary hover:bg-primary hover:text-white-fix"
                            x-on:click="navigate('{{ route('leader.verifications.detail.kinship', ['userID' => $userID]) }}')"
                        >
                            Kembali
                        </x-button>
                        <x-group class="gap-3">
                            <x-button
                                class="px-4 bg-transparent border rounded-lg text-danger-100 border-danger-100 hover:bg-danger-100 hover:text-white-fix"
                                x-on:click="toggleDecline()"
                            >
                                Tolak Data
                            </x-button>
                            <x-button
                                class="px-4 rounded-lg"
                                type="submit"
                                x-on:click="toggleAccept()"
                            >
                                Verifikasi Data
                            </x-button>
                        </x-group>
                    </x-group>
                </x-stack>
            </form>
        </x-box-wrapper>

        <x-box-wrapper
            class="section-box"
            x-data="{
                verified: false,
            }"
        >
            <form
                class="w-full"
                x-on:submit.prevent="() => {
                    $wire.setTuitionCategory(candidateTuitionCategory)
                }"
            >
                <x-stack class="w-full gap-4 md:gap-8">
                    <x-text class="text-2xl font-bold text-primary md:text-3xl">
                        Uang Kuliah Tunggal
                    </x-text>

                    <x-select
                        label="Golongan Uang Kuliah Tunggal (UKT)"
                        placeholder="Pilih Golongan Uang Kuliah Tunggal (UKT)"
                        required
                        :data="$tuitionCategory"
                        x-model="candidateTuitionCategory"
                    />

                    <x-group class="justify-end w-full">
                        <x-button
                            type="submit"
                            x-bind:disabled="verified"
                        >
                            Selesai
                        </x-button>
                    </x-group>
                </x-stack>
            </form>
        </x-box-wrapper>
    </x-stack>

    <x-modal.form
        title="Terima Verifikasi Data"
        titleClass="bg-info-100"
        :buttonClass="[
            'cancel' => 'hover:bg-info-200 text-info border border-info',
            'submit' => 'bg-info-100 hover:bg-info-200',
        ]"
        model="acceptDataModal"
        x-data="{
            feedback: '',
        }"
        x-on:submit.prevent="() => {
            $wire.verifyCandidateDocument()
            close()
        }"
    >
        <x-input.textarea
            label="Berikan feedback penerimaan verifikasi data"
            placeholder="Mis. Selamat, kamu lolos verifikasi data untuk masuk ITH."
            required
        />
    </x-modal.form>

    <x-modal.form
        title="Tolak Verifikasi Data"
        titleClass="bg-danger-100"
        :buttonClass="[
            'cancel' => 'hover:bg-danger-200 text-danger border border-danger',
            'submit' => 'bg-danger-100 hover:bg-danger-200',
        ]"
        model="declineDataModal"
        x-data="{
            feedback: '',
        }"
        x-on:submit.prevent="() => {
            $wire.rejectCandidateDocument()
            close()
        }"
    >
        <x-input.textarea
            label="Berikan feedback penolakan verifikasi data"
            placeholder="Mis. Foto Rumah bagian depannya kurang kelihatan"
            required
        />
    </x-modal.form>
</x-user.leader>
