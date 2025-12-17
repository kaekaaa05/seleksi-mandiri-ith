<x-user.participant-sm :user="$user"
    x-data="{ opened: false }"
    x-init="() => {
        setInterval(() => {
            $wire.check()
        }, 2500)
    }"
>

    <x-stack class="panel-root">
        <x-group class="justify-between w-full">
            <x-page-title text="Pembayaran UKT" />
            <x-page-label
                class="w-fit bg-success-300 text-black/60"
                text="Lulus"
            />
        </x-group>

        <x-stack class="gap-2">

            <x-page-label
                text="Periksa kelengkapan data dengan baik. Seluruh data yang ada
                didapatkan dari daftar mahasiswa yang lulus SNBP dan SNBT di ITH. Jika terdapat kesalahan data
                silahkan hubungi Operator atau Admin."
            />

            <x-page-label
                class="text-black bg-info-100"
                text="Persetujuan :"
            >

                <span class="px-10 text-black -indent-5">
                    <li>Sesuai dengan pasal undang undang nomor 12 tahun 2012 pasal 13 definisi
                        mahasiswa adalah Mahasiswa sebagai anggota Sivitas Akademika diposisikan
                        sebagai insan dewasa yang memiliki kesadaran sendiri dalam mengembangkan
                        potensi diri di Perguruan Tinggi untuk menjadi intelektual, ilmuwan,
                        praktisi, dan/atau profesional.
                    </li>
                    <li>
                        Berdasarkan definisi diatas anda selaku mahasiswa dan orang dewasa dituntut
                        memberikan informasi yang sesuai dengan fakta atau kenyataan yang
                        sebenarnya.
                    </li>
                    <li>
                        Informasi yang anda berikan akan diberikan kepada pemerintah negara kesatuan
                        republik indonesia untuk digunakan sebagaimana mestinya.
                    </li>
                </span>

            </x-page-label>
        </x-stack>


        <x-box-wrapper class="section-box">

            <x-stack class="w-full gap-y-4">

                <span class="text-3xl font-semibold text-primary">Kelengkapan Data</span>
                <span class="font-normal text-gray-400">Lengkapi data terlebih dahulu
                    untuk mendapatkan nominal UKT yang dibayarkan.</span>
                <div class="h-[1px] w-full bg-gray-400"></div>


                <span class="text-2xl font-semibold text-primary">Lengkapi Dokumen</span>

                <x-grid class="w-full gap-3 md:grid-cols-2 md:gap-6 place-items-end">

                    <x-input.file
                        label="Foto Rumah Tampak Depan (jpg, jpeg, png, pdf)"
                        accept="image/*,application/pdf"
                        wire:model="photoFrontOfHouse"
                        viewable
                    />
                    <x-input.file
                        label="Foto Ruang Tamu (jpg, jpeg, png, pdf)"
                        accept="image/*,application/pdf"
                        wire:model="photoSittingRoom"
                        viewable
                    />
                    <x-input.file
                        label="Foto Ruang Tengah/Ruang Keluarga (jpg, jpeg, png, pdf)"
                        accept="image/*,application/pdf"
                        wire:model="photoLivingRoom"
                        viewable
                    />
                    <x-input.file
                        label="Foto Ruang Dapur (jpg, jpeg, png, pdf)"
                        accept="image/*,application/pdf"
                        wire:model="photoKitchen"
                        viewable
                    />
                    <x-input.file
                        label="Dokumen Pendapatan Orang Tua (jpg, jpeg, png, pdf)"
                        accept="image/*,application/pdf"
                        wire:model="parentsIncomeDocument"
                        viewable
                    />
                    <x-input.file
                        label="Foto Rekening Tagihan Listrik (jpg, jpeg, png, pdf)"
                        accept="image/*,application/pdf"
                        wire:model="electricityBill"
                        viewable
                    />
                    <x-input.file
                        label="Kartu Keluarga (jpg, jpeg, png, pdf)"
                        accept="image/*,application/pdf"
                        wire:model="photoFamilyCard"
                        viewable
                    />

                </x-grid>

                <x-group class="justify-between w-full mt-4">
                    <x-button
                        x-on:click="navigate('{{ route('participant.sm.payment.kinship') }}')"
                        class="bg-transparent border border-primary-200 group hover:bg-primary"
                    >
                        <span class="text-primary group-hover:text-white-fix">Kembali</span>
                    </x-button>

                    <x-group class="space-x-3">
                        <i
                            class="{{ !$isReady && $isStartedSpinning ? 'ph ph-cloud-arrow-up animate-bounce text-3xl text-gray-400' : 'hidden' }}">
                        </i>
                        <x-button
                            x-on:click="opened = true"
                            :disabled="!$isReady"
                            class="gap-3"
                        >
                            Selesai
                        </x-button>
                    </x-group>

                </x-group>

            </x-stack>
        </x-box-wrapper>
    </x-stack>

    <x-modal.confirm
        title="Konfirmasi Registrasi"
        submitButtonModel="checked"
        model="opened"
        x-data="{
            checked: false,
        }"
        x-on:submit.prevent="() => {
            $wire.save()
            close()
        }"
    >
        <x-input.checkbox
            x-model="checked"
            label="Saya telah mengecek ulang data saya dan memastikan bahwa semuanya benar."
        />
    </x-modal.confirm>


</x-user.participant-sm>
