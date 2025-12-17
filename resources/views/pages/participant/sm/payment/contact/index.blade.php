<x-user.participant-sm :user="$user"
    x-data="{
        data: {
            phone_number: '{{ $user->contact->phone_number }}',
            email: '{{ $user->email }}',
            address: text('{{ htmlspecialchars($user->contact->address) }}'),
            rt: '{{ $user->contact->rt }}',
            rw: '{{ $user->contact->rw }}',
            province: '{{ $user->contact->province }}',
            district: '{{ $user->contact->district }}',
            sub_district: '{{ $user->contact->sub_district }}',
            neighbourhood: '{{ $user->contact->neighbourhood }}',
        }
    }"
    x-init="() => {
        $watch('data.province', e => {
            $wire.setProvince(e)
        })
        $watch('data.district', e => {
            $wire.setDistrict(e)
        })
        $watch('data.sub_district', e => {
            $wire.setSubDistrict(e)
        })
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
                <span class="font-normal text-gray-400">
                    Lengkapi data terlebih dahulu untuk
                    mendapatkan nominal UKT yang dibayarkan.
                </span>
                <div class="h-[1px] w-full bg-gray-400"></div>

                <span class="text-2xl font-semibold text-primary">
                    Kontak Peserta
                </span>

                <x-grid class="w-full grid-cols-1 gap-4 lg:grid-cols-2">

                    <x-input.text
                        label="Nomor Telepon"
                        x-model="data.phone_number"
                    >
                    </x-input.text>

                    <x-input.text
                        label="Email"
                        x-model="data.email"
                    >
                    </x-input.text>

                    <x-input.text
                        label="Alamat"
                        x-model="data.address"
                    >
                    </x-input.text>

                    <x-grid class="w-full gap-2 md:grid-cols-2">
                        <x-input.text
                            label="RW"
                            degraded
                            x-model="data.rw"
                        >
                        </x-input.text>
                        <x-input.text
                            label="RT"
                            degraded
                            x-model="data.rt"
                        >
                        </x-input.text>
                    </x-grid>

                    <x-select
                        label="Provinsi"
                        placeholder="{{ $user->contact->province_name ?? 'Provinsi'}}"
                        :data="$provinces"
                        x-model="data.province"
                    >
                    </x-select>
                    <x-select
                        label="Kabupaten / Kota"
                        placeholder="{{ $user->contact->district_name ?? 'Kabupaten / Kota'}}"
                        :data="$districts"
                        x-model="data.district"
                        >
                    </x-select>
                    <x-select
                        label="Kecamatan"
                        placeholder="{{ $user->contact->sub_district_name ?? 'Kecamatan'}}"
                        :data="$subdistricts"
                        x-model="data.sub_district"
                    >
                    </x-select>
                    <x-select
                        label="Kelurahan"
                        placeholder="{{ $user->contact->neighbourhood_name ?? 'Kelurahan'}}"
                        :data="$villages"
                        x-model="data.neighbourhood"
                    >
                    </x-select>
                </x-grid>

                <x-group
                    justify="between"
                    class="w-full mt-4"
                >
                    <x-button
                        x-on:click="navigate('{{ route('participant.sm.payment') }}')"
                        class="bg-transparent border border-primary-200 group hover:bg-primary"
                    >
                        <span
                            class="text-primary group-hover:text-white-fix">Kembali</span></x-button>
                    <x-button
                        x-on:click="() => {
                            $wire.updateContact(data)
                        }"
                    >Selanjutnya</x-button>
                </x-group>

            </x-stack>
        </x-box-wrapper>
    </x-stack>

</x-user.participant-sm>
