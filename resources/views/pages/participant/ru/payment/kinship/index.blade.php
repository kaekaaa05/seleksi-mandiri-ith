<x-user.participant-ru x-data="{
    editing: false,
    data: {},
    toggleEdit($id, $kekerabatan, $nik, $nama, $tempat_lahir, $tanggal_lahir, $jenis_kelamin, $pernikahan, $agama, $pendapatan, $profesi, $hidup) {
        this.editing = true;
        this.data = {
            id: $id,
            kekerabatan: $kekerabatan,
            nik: $nik,
            nama: $nama,
            tempat_lahir: $tempat_lahir,
            tanggal_lahir: $tanggal_lahir,
            jenis_kelamin: $jenis_kelamin,
            pernikahan: $pernikahan,
            agama: $agama,
            pendapatan: $pendapatan,
            profesi: $profesi,
            hidup: $hidup,
        }
    }
}">
    <x-stack class="panel-root">

        <x-page-title text="Pembayaran UKT" />

            {{-- <x-page-label
                text="Batas waktu untuk melengkapi data dan pembayaran UKT awal adalah
                    28 Januari  2024."
            >
            </x-page-label> --}}

            <x-page-label
                text="
                Periksa kelengkapan data dengan baik. Seluruh data yang ada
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
                <span class="p-1 text-2xl font-semibold text-primary">Kekerabatan</span>
                {{-- TABLE --}}

                <livewire:tables.participant.ru.payment.kinship :key="$table_kinship" />

            </x-stack>

            <x-group justify="between mt-7">
                <x-button
                    x-on:click="navigate('{{ route('participant.ru.payment.contact') }}')"
                    class="bg-transparent border border-primary-200 group hover:bg-primary"
                >
                    <span class="text-primary group-hover:text-white-fix">Kembali</span></x-button>
                <x-button
                    x-on:click="navigate('{{ route('participant.ru.payment.document') }}')">Selanjutnya</x-button>
            </x-group>

        </x-box-wrapper>
    </x-stack>

    <x-modal.form
        title="Edit Data Kekerabatan"
        model="editing"
        x-on:submit.prevent="() => {
            $wire.update(data)
            close()
        }"
    >
        {{-- $kekerabatan, $nik, $nama, $tempat_lahir, $tanggal_lahir, $jenis_kelamin, $pernikahan, $agama, $pendapatan, $profesi, $hidup --}}
        <x-grid class="w-full gap-4 overflow-visible md:grid-cols-2">
            <x-select
                label="Kekerabatan"
                placeholder="Pilih Kekerabatan"
                :data="Options::relatives()"
                x-model="data.kekerabatan"
            />
            <x-input.text
                label="NIK"
                placeholder="NIK"
                x-model="data.nik"
            />
            <x-input.text
                label="Nama"
                placeholder="Nama"
                x-model="data.nama"
            />
            <x-input.text
                label="Tempat Lahir"
                placeholder="Tempat Lahir"
                x-model="data.tempat_lahir"
            />
            <x-input.date
                label="Tanggal Lahir"
                placeholder="Tanggal Lahir"
                x-model="data.tanggal_lahir"
            />
            <x-select
                label="Jenis Kelamin"
                placeholder="Pilih Jenis Kelamin"
                :data="Options::gender()"
                x-model="data.jenis_kelamin"
            />
            <x-select
                label="Status Pernikahan"
                placeholder="Pilih Status Pernikahan"
                :data="[
                    [
                        'label' => 'Menikah',
                        'value' => 'MENIKAH',
                    ],
                    [
                        'label' => 'Belum Menikah',
                        'value' => 'BELUM_MENIKAH',
                    ],
                ]"
                x-model="data.pernikahan"
            />
            <x-select
                label="Agama"
                placeholder="Pilih Agama"
                x-model="data.agama"
                :data="Options::religion()"
            />
            <x-select
                label="Pendapatan"
                placeholder="Pendapatan"
                x-model="data.pendapatan"
                :data="Options::monthlyIncome()"
            />
            <x-select
                label="Profesi"
                placeholder="Profesi"
                x-model="data.profesi"
                :data="Options::profession()"
            />
            <x-select
                label="Status Hidup"
                placeholder="Pilih Status Hidup"
                x-model="data.hidup"
                :data="[
                    ['value' => 'true', 'label' => 'Hidup'],
                    ['value' => 'false', 'label' => 'Meninggal'],
                ]"
            />
        </x-grid>


    </x-modal.form>

</x-user.participant-ru>
