<x-user.operator-sm
    :user="$user"
    x-data="{
        confirmModal: false,
        rejectDataModal: false,
        feedback: null,
        postData: {
            user_id: '{{ $candidate->id }}',
            kemampuan_penalaran_umum: '{{ $candidate->utbkScores->kemampuan_penalaran_umum ?? 0 }}',
            kemampuan_kuantitatif: '{{ $candidate->utbkScores->kemampuan_kuantitatif ?? 0 }}',
            pengetahuan_dan_pemahaman_umum: '{{ $candidate->utbkScores->pengetahuan_dan_pemahaman_umum ?? 0 }}',
            kemampuan_memahami_bacaan_dan_menulis: '{{ $candidate->utbkScores->kemampuan_memahami_bacaan_dan_menulis ?? 0 }}',
            literasi_bahasa_indonesia: '{{ $candidate->utbkScores->literasi_bahasa_indonesia ?? 0 }}',
            literasi_bahasa_inggris: '{{ $candidate->utbkScores->literasi_bahasa_inggris ?? 0 }}',
            tes_penalaran_matematika: '{{ $candidate->utbkScores->tes_penalaran_matematika ?? 0 }}',
            nomor_ujian: '{{ $candidate->utbkScores->nomor_ujian ?? '-' }}',
            program_studi: '{{ $candidate->student->study_program_id ?? '' }}',
            nama: '{{ $candidate->name }}',
            nomor_peserta: '{{ $candidate->profile->reg_number }}'
        },
    }"
>
    <x-stack class="items-center w-full min-h-full px-3 md:px-0">

        <x-header-pre-user />

        <x-group class="w-full max-w-3xl py-4 md:min-h-full md:flex-1 md:items-center ">
            <x-stack class="w-full gap-4 md:gap-6">
                @if ($candidate->registrationDocuments->is_verified)
                    <x-page-label text="Dokumen telah diverifikasi!" />
                @endif
                <x-box-wrapper class="w-full px-5 py-6 rounded-lg md:px-8 md:rounded-xl">
                    <x-stack class="w-full">
                        <x-grid class="w-full gap-3 md:gap-6 place-items-end">
                            <x-input.file
                                label="Sertifikat"
                                accept="image/*,application/pdf"
                                viewable
                                required
                                viewonly
                                :fileName="$registration_docs"
                            />
                            @if (strpos($candidate->profile->typeOfRegistration->name, 'UTBK'))
                                <x-grid class="w-full gap-y-4 md:gap-x-5 md:grid-cols-2">
                                    <x-input.text
                                        label="Nomor Peserta"
                                        placeholder="Nomor Peserta"
                                        x-model="postData.nomor_ujian"
                                        required
                                    ></x-input.text>
                                    <x-input.text
                                        label="Kemampuan Penalaran Umum"
                                        placeholder="Kemampuan Penalaran Umum"
                                        x-model="postData.kemampuan_penalaran_umum"
                                        required
                                    ></x-input.text>
                                    <x-input.text
                                        label="Kemampuan Kuantitatif"
                                        placeholder="Kemampuan Kuatitatif"
                                        x-model="postData.kemampuan_kuantitatif"
                                        required
                                    ></x-input.text>
                                    <x-input.text
                                        label="Pengetahuan dan Pemahaman Umum"
                                        placeholder="Pengetahuan dan Pemahaman Umum"
                                        x-model="postData.pengetahuan_dan_pemahaman_umum"
                                        required
                                    ></x-input.text>
                                    <x-input.text
                                        label="Kemampuan memahami bacaan dan menulis"
                                        placeholder="Kemampuan memahami bacaan dan menulis"
                                        x-model="postData.kemampuan_memahami_bacaan_dan_menulis"
                                        required
                                    ></x-input.text>
                                    <x-input.text
                                        label="Literasi Bahasa Indonesia"
                                        placeholder="Literasi Bahasa Indonesia"
                                        x-model="postData.literasi_bahasa_indonesia"
                                        required
                                    ></x-input.text>
                                    <x-input.text
                                        label="Literasi Bahasa Inggris"
                                        placeholder="Literasi Bahasa Inggris"
                                        x-model="postData.literasi_bahasa_inggris"
                                        required
                                    ></x-input.text>
                                    <x-input.text
                                        label="Penalaran Matematika"
                                        placeholder="Penalaran Matematika"
                                        x-model="postData.tes_penalaran_matematika"
                                        required
                                    >
                                    </x-input.text>
                                </x-grid>
                                @if ($candidate->registrationDocuments->is_verified)
                                    <x-select
                                        class=""
                                        label="Program Studi yang dilulusi"
                                        x-model="postData.program_studi"
                                        :data="$selected_major"
                                        :disabled="$candidate->profile->approvedStudyProgram
                                            ? true
                                            : false"
                                    />
                                @endif
                            @else
                                <x-grid class="w-full gap-y-4 md:gap-x-5 md:grid-cols-2">
                                    <x-input.text
                                        label="Nama Peserta"
                                        x-model="postData.nama"
                                        required
                                        disabled
                                    ></x-input.text>
                                    <x-input.text
                                        label="Nomor Peserta"
                                        x-model="postData.nomor_peserta"
                                        required
                                        disabled
                                    ></x-input.text>
                                </x-grid>
                            @endif
                        </x-grid>
                    </x-stack>
                    <x-group class="justify-end w-full mt-4">
                        <x-group class="space-x-3">
                            <x-button
                                x-on:click="() => {
                                    $wire.verifyRegistration(postData)
                                    close()
                                }"
                                class="gap-3 "
                                :disabled="$candidate->registrationDocuments->is_verified
                                    ? true
                                    : false"
                                wire:loading.attr="disabled"
                                wire:loading.class='hover:!bg-surface-200'
                            >
                                <x-mini-loader wire:loading.class.remove='hidden' />
                                Verifikasi
                            </x-button>
                            <x-button
                                x-on:click="() => {
                                    rejectDataModal = !rejectDataModal
                                }"
                                class="bg-transparent border border-danger-200 text-danger-200 hover:bg-danger-200 hover:text-white-fix"
                                :disabled="$candidate->registrationDocuments->is_verified
                                    ? true
                                    : false"
                                wire:loading.attr="disabled"
                                wire:loading.class='hover:!bg-surface-200'
                            >
                                <x-mini-loader wire:loading.class.remove='hidden' />
                                Tolak
                            </x-button>
                            @if (strpos($candidate->profile->typeOfRegistration->name, 'UTBK'))
                                <x-button
                                    x-on:click="confirmModal = true"
                                    class="gap-3 "
                                    :disabled="!$candidate->registrationDocuments->is_verified ||
                                    $candidate->profile->approvedStudyProgram
                                        ? true
                                        : false"
                                >

                                    Simpan
                                </x-button>
                            @endif
                        </x-group>
                    </x-group>
                </x-box-wrapper>
            </x-stack>
        </x-group>
    </x-stack>
    <x-modal.confirm
        title="Konfirmasi"
        submitbuttonmodel="checked"
        model="confirmModal"
        x-data="{
            checked: false,
        }"
        x-on:submit.prevent="() => {
            $wire.save(postData)
            close()
        }"
    >
        <x-input.checkbox
            x-model="checked"
            label="Program Studi yang dipilih telah sesuai"
        />
    </x-modal.confirm>

    <x-modal.form
        title="Tolak Data"
        titleClass="bg-danger-100"
        :buttonClass="[
            'cancel' => 'hover:bg-danger-200 text-danger border border-danger',
            'submit' => 'bg-danger-100 hover:bg-danger-200',
        ]"
        model="rejectDataModal"
        x-on:submit.prevent="() => {
            $wire.rejectDocumentRegistration(postData.user_id, feedback)
            close()
        }"
    >
        <x-input.textarea
            label="Berikan feedback penerimaan verifikasi data"
            placeholder="Mis. Selamat, kamu lolos verifikasi data untuk masuk ITH."
            required
            x-model="feedback"
        />
    </x-modal.form>
    </x-user.admin>
