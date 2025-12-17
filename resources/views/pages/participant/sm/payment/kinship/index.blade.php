<x-user.participant-sm :user="$user"

x-data="{
    addModal: false,
    editModal: false,
    deleteModal: false,
    selectedUser: null,
    postData: {
        id: null,
        kekerabatan: null,
        nik: null,
        tempat_lahir: null,
        status_pernikahan: null,
        pendapatan: null,
        hidup: null,
        nama: null,
        jenis_kelamin: null,
        tanggal_lahir: null,
        agama: null,
        profesi: null,
    },
    editUser($id, $kekerabatan, $nik, $nama, $tempat_lahir, $tanggal_lahir, $jenis_kelamin, $pernikahan, $agama, $pendapatan, $profesi, $hidup) {
        this.editModal = true
        this.postData = {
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
        console.log(this.postData)
    },
    deleteUser($id) {
        this.postData.id = $id
        this.deleteModal = true
    },
    resetForm() {
        this.postData = {
            id: null,
            kekerabatan: null,
            nik: null,
            tempat_lahir: null,
            status_pernikahan: null,
            pendapatan: null,
            hidup: null,
            nama: null,
            jenis_kelamin: null,
            tanggal_lahir: null,
            agama: null,
            profesi: null,
        }
    }

}">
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
                <span class="font-normal text-gray-400">Lengkapi data terlebih dahulu untuk
                    mendapatkan nominal UKT yang dibayarkan.</span>
                <div class="h-[1px] w-full bg-gray-400"></div>

                <x-group class="justify-between w-full">
                    <span class="text-2xl font-semibold text-primary">Kekerabatan</span>
                    <x-button
                        x-on:click=" () => {
                            addModal = true
                            resetForm()
                        }"
                        class="p-3 bg-transparent border gap-x-3 border-primary group hover:bg-primary"
                    >
                        <i
                            class="font-semibold ph ph-plus text-primary group-hover:text-white-fix"></i>
                        <span class="font-semibold text-primary group-hover:text-white-fix">Tambah
                            Data</span>
                    </x-button>
                </x-group>

                <livewire:tables.participant.sm.payment.kinship :key="$table_kinship">

                    <x-group class="justify-between w-full mt-4">
                        <x-button
                            x-on:click="navigate('{{ route('participant.sm.payment.contact') }}')"
                            class="bg-transparent border border-primary-200 group hover:bg-primary"
                        >
                            <span
                                class="text-primary group-hover:text-white-fix">Kembali</span></x-button>
                        <x-button
                            :disabled="count($user->relatives) == 0 ? true : false"
                            x-on:click="navigate('{{ route('participant.sm.payment.document') }}')"
                        >Selanjutnya</x-button>
                    </x-group>

            </x-stack>


        </x-box-wrapper>
    </x-stack>

    <x-modal.form
        model="addModal"
        title="Tambah Kekerabatan"
        x-on:submit.prevent="() => {
            $wire.store(postData)
            addModal = false
            resetForm()
        }"
    >

        <x-grid class="w-full gap-4 overflow-visible md:grid-cols-2">
            <x-select
                label="Kekerabatan"
                placeholder="Pilih Kekerabatan"
                :data="Options::relatives()"
                x-model="postData.kekerabatan"
            />
            <x-input.text
                label="Nomor Induk Kependudukan (NIK)"
                placeholder="Nomor Induk Kependudukan (NIK)"
                x-model="postData.nik"
            />

            <x-input.text
                label="Tempat Lahir"
                placeholder="Tempat Lahir"
                x-model="postData.tempat_lahir"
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
                x-model="postData.pernikahan"
            />
            <x-select
                label="Pendapatan/Bulan"
                placeholder="Pendapatan"
                x-model="postData.pendapatan"
                :data="Options::monthlyIncome()"
            />
            <x-select
                label="Hidup"
                placeholder="Pilih Status Hidup"
                x-model="postData.hidup"
                :data="[
                    ['value' => 'true', 'label' => 'Hidup'],
                    ['value' => 'false', 'label' => 'Meninggal'],
                ]"
            />
            <x-input.text
                label="Nama"
                x-model="postData.nama"
            />
            <x-select
                label="Jenis Kelamin"
                placeholder="Pilih Jenis Kelamin"
                :data="Options::gender()"
                x-model="postData.jenis_kelamin"
            />
            <x-input.date
                label="Tanggal Lahir"
                x-model="postData.tanggal_lahir"
            />
            <x-select
                label="Agama"
                placeholder="Pilih Agama"
                x-model="postData.agama"
                :data="Options::religion()"
            />
            <x-select
                label="Profesi"
                placeholder="Profesi"
                x-model="postData.profesi"
                :data="Options::profession()"
            />
        </x-grid>

    </x-modal.form>

    <x-modal.form
        model="editModal"
        title="Tambah Kekerabatan"
        x-on:submit.prevent="() => {
            $wire.store(postData)
            editModal = false
            resetForm()
        }"
    >

        <x-grid
            class="grid w-full grid-cols-2 gap-x-5 max-md:grid max-md:grid-cols-1 max-md:gap-y-5"
        >

            <x-stack class="w-full gap-y-3">
                <x-select
                    label="Kekerabatan"
                    placeholder="Pilih Kekerabatan"
                    :data="Options::relatives()"
                    x-model="postData.kekerabatan"
                />
                <x-input.text
                    label="Nomor Induk Kependudukan (NIK)"
                    placeholder="Nomor Induk Kependudukan (NIK)"
                    x-model="postData.nik"
                />

                <x-input.text
                    label="Tempat Lahir"
                    placeholder="Tempat Lahir"
                    x-model="postData.tempat_lahir"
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
                    x-model="postData.pernikahan"
                />
                <x-select
                    label="Pendapatan/Bulan"
                    placeholder="Pendapatan"
                    x-model="postData.pendapatan"
                    :data="Options::monthlyIncome()"
                />
                <x-select
                    label="Hidup"
                    placeholder="Pilih Status Hidup"
                    x-model="postData.hidup"
                    :data="[
                        ['value' => 'true', 'label' => 'Hidup'],
                        ['value' => 'false', 'label' => 'Meninggal'],
                    ]"
                />
            </x-stack>

            <x-stack class="w-full gap-y-3">
                <x-input.text
                    label="Nama"
                    x-model="postData.nama"
                />
                <x-select
                    label="Jenis Kelamin"
                    placeholder="Pilih Jenis Kelamin"
                    :data="Options::gender()"
                    x-model="postData.jenis_kelamin"
                />
                <x-input.date
                    label="Tanggal Lahir"
                    x-model="postData.tanggal_lahir"
                />
                <x-select
                    label="Agama"
                    placeholder="Pilih Agama"
                    x-model="postData.agama"
                    :data="Options::religion()"
                />
                <x-select
                    label="Profesi"
                    placeholder="Profesi"
                    x-model="postData.profesi"
                    :data="Options::profession()"
                />
            </x-stack>

        </x-grid>
    </x-modal.form>


    <x-modal.delete
        model="deleteModal"
        title="Hapus Data"
        x-on:submit.prevent="() => {
            $wire.delete(postData.id)
            deleteModal = false
        }"
    />

</x-user.participant-sm>
