<x-user.participant-sm :user="$user"

x-data="{ opened: false }">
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


        <x-stack class="gap-y-2">

            {{-- <x-page-label
                text="Batas waktu untuk melengkapi data dan pembayaran UKT awal adalah
                    28 Januari  2024."
            >
            </x-page-label> --}}

            <x-page-label
                text="Periksa kelengkapan data dengan baik. Seluruh data yang ada
                    didapatkan dari daftar mahasiswa yang lulus SNBP dan SNBT di ITH. Jika terdapat kesalahan data
                    silahkan hubungi Operator atau Admin."
            >
            </x-page-label>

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

        <x-stack class="items-center mx-auto space-y-10 max-md:pb-8">

            <x-stack class="items-center w-full py-8 max-md:pb-8">

                <x-stack class="items-center space-y-4">
                    <img
                        src="{{ asset('images/waiting-verification.svg') }}"
                        class="my-5 animate-spin-slow"
                    />
                    <span class="text-xl font-bold text-gray-400 animate-pulse">Menunggu verifikasi...</span>
                </x-stack>
    
                <!-- <x-button
                    x-on:click="opened = !opened"
                    class="bg-transparent border text-danger-300 border-danger-300 hover:bg-danger-300 hover:text-white"
                >Ubah Data
                </x-button> -->
    
            </x-stack>
        </x-stack>
    </x-stack>

    <x-base-modal
        title="Ubah Data"
        titleClass="bg-danger-100"
        model="opened"
    >
        <x-stack
            x-data="{
                checked: false,
            }"
            class="w-full p-3 gap-y-2"
        >

            <x-group class="w-full gap-x-3">
                <div class="flex mb-auto rounded-full bg-danger-100">
                    <i class="p-1 text-5xl text-white ph ph-warning-circle"></i>
                </div>
                <x-stack>
                    <span class="text-2xl text-danger-100">Konfirmasi Ubah Data</span>
                    <span class="text-md text-surface-300">
                        Jika kamu menekan ubah, maka permintaan yang dikirimkan<br>sebelumnya akan
                        dibatalkan.
                    </span>
                </x-stack>
            </x-group>

            <x-group class="w-full gap-x-2">
                <div>
                    <x-input.checkbox
                        x-model="checked"
                        {{-- x-on:click="console.log(checked)" --}}
                        label="Saya telah mengecek ulang data saya dan memastikan bahwa
                         semuanya benar."
                    />
                </div>

            </x-group>

            <x-group
                justify="end"
                class="w-full gap-x-3"
            >
                <x-button
                    x-on:click="close()"
                    class="bg-transparent border text-danger-100 border-danger-100 hover:bg-transparent"
                >
                    Batal
                </x-button>

                <x-button
                    x-on:click="navigate('{{ route('participant.sm.payment') }}')"
                    x-bind:disabled="!checked"
                >
                    Submit
                </x-button>

            </x-group>

        </x-stack>
    </x-base-modal>



</x-user.participant-sm>
