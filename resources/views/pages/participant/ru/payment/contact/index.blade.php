<x-user.participant-ru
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
            console.log(e)
            $wire.setProvince(e)
        })
        $watch('data.district', e => {
            console.log(e)
            $wire.setDistrict(e)
        })
        $watch('data.sub_district', e => {
            console.log(e)
            $wire.setSubDistrict(e)
        })
    }"
>
    
    <x-stack class="panel-root">

        <x-page-title text="Pembayaran UKT" />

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

        <x-box-wrapper class="section-box">

            <x-stack class="w-full gap-y-2">

                <x-stack class="w-full space-y-2">
                    <span class="text-3xl font-semibold text-primary">Kelengkapan Data</span>
                    <span class="font-normal text-gray-400">
                        Lengkapi data terlebih dahulu untuk
                        mendapatkan nominal UKT yang dibayarkan.
                    </span>
                    <div class="h-[1px] w-full bg-gray-400"></div>
                </x-stack>

                    <x-grid class="w-full gap-4 md:grid-cols-2 md:gap-8">
                        <x-input.text
                            label="Nomor Telepon"
                            placeholder="Nomor Telepon"
                            required
                            x-model="data.phone_number"
                        />

                        <x-input.text
                            label="Email"
                            placeholder="Email"
                            required
                            x-model="data.email"
                        />

                        <x-input.text
                            label="Alamat"
                            placeholder="Alamat"
                            required
                            x-model="data.address"
                        />

                        <x-grid class="w-full gap-3 md:grid-cols-2">
                            <x-input.text
                                label="RT"
                                placeholder="RT"
                                required
                                x-model="data.rt"
                            />

                            <x-input.text
                                label="RW"
                                placeholder="RW"
                                required
                                x-model="data.rw"
                            />
                        </x-grid>

                        <x-select
                            label="Provinsi"
                            placeholder="{{ $participant->contact->province_name ?? 'Provinsi' }}"
                            x-model="data.province"
                            :data="$provinces"
                        />

                        <x-select
                            label="Kabupaten / Kota"
                            placeholder="{{ $participant->contact->district_name ?? 'Kabupaten / Kota' }}"
                            x-model="data.district"
                            :data="$districts"
                        />

                        <x-select
                            label="Kecamatan"
                            placeholder="{{ $participant->contact->sub_district_name ?? 'Kecamatan' }}"
                            x-model="data.sub_district"
                            :data="$subdistricts"
                        />

                        <x-select
                            label="Kelurahan"
                            placeholder="{{ $participant->contact->neighbourhood_name ?? 'Kelurahan' }}"
                            x-model="data.neighbourhood"
                            :data="$villages"
                        />

                    </x-grid>

                <x-group
                    justify="between"
                    class="w-full mt-4"
                >
                    <x-button
                        x-on:click="navigate('{{ route('participant.ru.payment') }}')"
                        class="bg-transparent border border-primary-200 group hover:bg-primary"
                    >
                        <span
                            class="text-primary group-hover:text-white-fix">Kembali</span></x-button>
                    <x-button
                        x-on:click="() => {
                            $wire.updateContact(data)
                        }"
                    >
                        Selanjutnya
                    </x-button>
                </x-group>

            </x-stack>
        </x-box-wrapper>
    </x-stack>

</x-user.participant-ru>
