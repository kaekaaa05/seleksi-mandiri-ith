<x-user.participant-sm :user="$user"
    x-data="{
    confirmModal: false,
    postData: {
        kemampuan_penalaran_umum: '{{ $user->utbkScores->kemampuan_penalaran_umum  ?? '0'}}',
        kemampuan_kuantitatif: '{{ $user->utbkScores->kemampuan_kuantitatif ?? '0'}}',
        pengetahuan_dan_pemahaman_umum: '{{ $user->utbkScores->pengetahuan_dan_pemahaman_umum ?? '0'}}',
        kemampuan_memahami_bacaan_dan_menulis: '{{ $user->utbkScores->kemampuan_memahami_bacaan_dan_menulis ?? '0'}}',
        literasi_bahasa_indonesia: '{{ $user->utbkScores->literasi_bahasa_indonesia ?? '0'}}',
        literasi_bahasa_inggris: '{{ $user->utbkScores->literasi_bahasa_inggris ?? '0'}}',
        tes_penalaran_matematika: '{{ $user->utbkScores->tes_penalaran_matematika ?? '0'}}',
        nomor_ujian: '{{ $user->utbkScores->nomor_ujian ?? '0' }}'
    },
}">
    <x-stack class="items-center w-full min-h-full px-3 md:px-0">

        <x-header-pre-user />

        <x-group class="w-full max-w-3xl py-4 md:min-h-full md:flex-1 md:items-center md:py-12">
            <x-stack class="w-full gap-4 md:gap-6">
                {{-- <x-page-label 
                    text="Wawancara peserta Jalur POSK dan Jalur Hafidz Quran akan dilaksanakan pada Jumat, 28 Juni 2024. 
                        Jalur POSK dilaksanakan pada pukul 08.00 - 09.00 WITA dan Jalur Hafidz Quran dilaksanakan pada pukul 09.00 - 10.00 WITA." 
                /> --}}
                @if(isset($user->registrationDocuments) && $user->registrationDocuments->is_verified)
                <x-group class="gap-x-5">
                    <i class="mb-auto text-5xl ph ph-check text-success-200"></i>

                    <x-stack class="flex-1 gap-y-2">

                        <span class="text-4xl text-success-200">Dokumen Kamu Telah Diverifikasi</span>
                        <span class="text-xl font-bold">Silahkan Tunggu Info Kelanjutannya Dari Admin!</span>

                    </x-stack>
                </x-group>
                @elseif(isset($user->registrationDocuments))
                <x-page-label text="Silahkan Tunggu Admin/Operator Untuk Memverifikasi Dokumen Anda." />
                @endif

                @if(isset($user->registrationDocuments) && !$user->registrationDocuments->is_verified && $user->registrationDocuments->feedback)
                <x-page-label
                    text="DOKUMEN DITOLAK!"
                >
                Catatan: {{ $user->registrationDocuments->feedback }}
                </x-page-label>
                @endif

                <x-box-wrapper class="w-full px-5 py-6 rounded-lg md:px-8 md:rounded-xl">
                    <x-stack class="w-full">
                        <x-grid class="w-full gap-3 md:gap-6 place-items-end">
                            <x-input.file
                                label="{{ strpos($user->profile->typeOfRegistration->name, 'UTBK')
                                    ? 'Sertifikat UTBK'
                                    : 'Dokumen Prestasi (Piagam, Sertifikat, Sertifikat Hafidz, dll). Apabila lebih dari satu, silahkan dijadikan satu file dalam format PDF.' }}"
                                accept="image/*,application/pdf"
                                viewable
                                viewonly
                                required
                                wire:model="registration_docs"
                                :fileName="$registration_docs_path"
                            />
                            @if (strpos($user->profile->typeOfRegistration->name, 'UTBK'))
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
                            @endif

                        </x-grid>
                    </x-stack>
                    <x-group class="justify-end w-full mt-4">
                        <x-group class="space-x-3">
                            <i
                                wire:loading
                                class="text-3xl text-gray-400 ph ph-cloud-arrow-up animate-bounce"
                            >
                            </i>
                            @if(!$registration_docs_path)
                            <x-button
                                x-on:click="confirmModal = true"
                                class="gap-3 "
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
        title="Konfirmasi Registrasi"
        submitButtonModel="checked"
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
            label="Saya telah mengecek ulang data saya dan memastikan bahwa semuanya benar."
        />
    </x-modal.confirm>
</x-user.participant-sm>
