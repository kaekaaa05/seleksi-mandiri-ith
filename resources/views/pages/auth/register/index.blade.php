<x-guest-layout
    title="Registrasi"
    no-header
    x-data="{
        registrationModal: false,
        selectionModal: false,
        registrationConfirmation: false,
        postData: {
            type: '',
            name: '',
            email: '',
            nik: '',
            password: '',
            phone: '',
            password_confirmation: '',
            nisn: '',
            birth_date: '',
            graduation_year: ''
        },
    }"
    x-init="() => {
        setInterval(() => {
            $wire.check()
        }, 2500)
    }"
>
    <div class="flex items-center justify-center w-full min-h-screen bg-surface-200">

        <div
            class="container flex-1 w-full min-h-full max-h-7xl md:h-screen md:py-12 max-w-screen md:px-5">

            <x-box-wrapper class="w-full h-full mx-auto md:rounded-xl max-md:pb-12 max-w-7xl">

                <form
                    class="w-full h-full overflow-y-auto"
                    method="POST"
                    autocomplete="off"
                    x-on:submit.prevent="() => { 
                        alert('Formulir ini belum bisa di submit, silahkan cek kembali data yang anda masukkan.')
                     }"
                >
                    <x-stack class="items-center w-full pb-12">

                        <x-group
                            class="[&>div]:max-md:w-full w-full md:p-12 md:space-x-8"
                            justify="between"
                        >
                            <x-button
                                class="p-1 bg-transparent border rounded-full resize-none border-primary hover:bg-primary group w-fit max-md:m-5 max-md:h-full"
                                x-on:click="navigate('{{ route('common.homepage') }}')"
                            >
                                <i
                                    class="text-3xl ph-light ph-arrow-left md:text-4xl text-primary group-hover:text-white-fix">
                                </i>
                            </x-button>

                            <x-group
                                class="md:space-x-2 max-md:w-full max-md:mb-4 max-sm:px-4 max-md:px-8 "
                            >
                                <x-button
                                    x-on:click="registrationModal = !registrationModal"
                                    class="space-x-2 bg-transparent border border-warning-200 text-warning-200 md:p-3 hover:bg-warning-200 hover:text-white max-md:w-full"
                                >
                                    <i class="ph ph-book-open-text"></i>
                                    <span class="max-md:hidden">Baca Informasi Registrasi</span>
                                    <span class="md:hidden">Informasi Registrasi</span>
                                </x-button>

                                <x-button
                                    x-on:click="selectionModal = !selectionModal"
                                    class="space-x-2 bg-transparent border border-danger-200 text-danger-200 md:p-3 hover:bg-danger-200 hover:text-white max-md:w-full"
                                >
                                    <i class="ph ph-book-open-text"></i>
                                    <span class="max-md:hidden">Baca Informasi Metode Seleksi</span>
                                    <span class="md:hidden">Informasi Seleksi</span>
                                </x-button>
                            </x-group>

                        </x-group>

                        <x-stack class="w-full max-w-4xl gap-5 px-4 md:px-12">

                            <x-group class="w-full md:gap-x-4 -ms-3 max-md:justify-center">
                                <i
                                    class="ph ph-note-pencil text-8xl md:text-9xl text-accent-200"></i>
                                <x-stack class="font-bold">
                                    <span
                                        class="text-4xl text-primary md:text-6xl ">Registrasi</span>
                                    <span
                                        class="w-full text-xl text-right text-surface-300 md:text-2xl"
                                    >
                                        Seleksi Mandiri
                                    </span>
                                </x-stack>
                            </x-group>

                            <x-grid class="w-full gap-y-4 md:gap-x-5 md:grid-cols-2">

                                <x-select
                                    label="Jenis Pendaftaran"
                                    :data="Options::typeOfSmRegistration()"
                                    x-model="postData.type"
                                    required
                                />

                                <x-input.file
                                    label="Pilih Foto (jpg, jpeg, png) 5MB"
                                    accept="image/*"
                                    viewable
                                    wire:model="photo"
                                    required
                                />

                                <x-input.text
                                    label="Nama Lengkap"
                                    placeholder="Nama Lengkap"
                                    x-model="postData.name"
                                    required
                                >
                                    <i class="ph ph-user"></i>
                                </x-input.text>

                                <x-input.text
                                    label="Email"
                                    placeholder="Email"
                                    x-model="postData.email"
                                    required
                                >
                                    <i class="ph ph-envelope"></i>
                                </x-input.text>

                                <x-input.text
                                    label="Nomor Induk Kependudukan (NIK)"
                                    placeholder="Nomor Induk Kependudukan (NIK)"
                                    x-model="postData.nik"
                                    required
                                >
                                    <i class="ph ph-identification-card"></i>
                                </x-input.text>

                                <x-input.password
                                    label="Password"
                                    placeholder="Password"
                                    x-model="postData.password"
                                    required
                                />

                                <x-input.text
                                    label="Nomor Telefon"
                                    placeholder="Nomor Telefon"
                                    x-model="postData.phone"
                                    required
                                >
                                    <i class="ph ph-phone"></i>
                                </x-input.text>

                                <x-input.password
                                    label="Konfirmasi Password"
                                    placeholder="Konfirmasi Password"
                                    x-model="postData.password_confirmation"
                                />

                                <x-input.file
                                    label="Ijazah/SKL/Transkrip Asli (PDF) 5MB"
                                    accept="application/pdf"
                                    viewable
                                    wire:model="certificate"
                                    required
                                />

                                <x-input.text
                                    label="NISN"
                                    placeholder="NISN (10 Digit)"
                                    x-model="postData.nisn"
                                    required
                                    min="10"
                                >
                                </x-input.text>

                                <x-input.date
                                    label="Tanggal Lahir (Maksimal 22 Tahun)"
                                    degraded
                                    required
                                    x-model="postData.birth_date"
                                >
                                </x-input.date>

                                <x-input.text
                                    label="Tahun Lulus SMA/MA/SMK/sederajat"
                                    placeholder="Tahun Lulus"
                                    x-model="postData.graduation_year"
                                    required
                                >
                                </x-input.text>
                            </x-grid>

                            <x-group class="space-x-3">
                                <x-button
                                    class="rounded-xl max-md:w-full"
                                    x-on:click="registrationConfirmation = !registrationConfirmation"
                                    class="self-start"
                                    :disabled="!$isReady"
                                >
                                    Registrasi
                                </x-button>
                                <i wire:loading
                                    class="text-3xl text-gray-400 ph ph-cloud-arrow-up animate-bounce">
                                </i>
                            </x-group>

                        </x-stack>

                    </x-stack>

                </form>

            </x-box-wrapper>

        </div>

    </div>

    <x-base-modal
        title="Info"
        titleClass="bg-warning-100"
        model="registrationModal"
        size="xl"
    >
        <x-stack class="w-full">
            <x-group class="px-5 gap-x-3">
                <div class="flex p-2 mb-auto rounded-full bg-warning-100">
                    <i class="p-1 text-3xl text-white ph ph-book-open-text"></i>
                </div>
                <span class="text-2xl font-semibold text-warning-100">Informasi Registrasi</span>
            </x-group>
            <ol
                class="w-full px-10 py-3 list-decimal"
                type="1"
            >
                <li>Gunakan peramban (Browser) Google Chrome yang terbaru (updated).</li>
                <li>Kata sandi (Password) menggunakan aturan kombinasi antara huruf kecil, huruf
                    besar, tanda baca, dan angka.</li>
                <li>Nomor Induk Kependudukan adalah 16 digit angka yang tertera pada Kartu Tanda
                    Penduduk Anda.</li>
                <li>Gunakan nomor telepon yang terkoneksi dengan applikasi WhatsApp agar mudah untuk
                    dihubungi oleh pihak penyelenggara.</li>
                <li>Foto diri (pas foto) minimal berukuran 200 kilobyte dan maximum berukuran 5120
                    kilobyte (5 megabyte) yang tipe filenya jpeg, jpg, png, dengan format dimensi
                    portrait.</li>
                <li>Sistem akan mengirimkan surat konfirmasi (confirm email) ke email yang anda
                    gunakan untuk registrasi.</li>
            </ol>
        </x-stack>
    </x-base-modal>

    <x-base-modal
        title="Info"
        titleClass="bg-danger-100"
        model="selectionModal"
        size="3xl"
    >
        <x-stack class="w-full gap-y-3">
            <x-group class="px-5 gap-x-3">
                <div class="flex p-2 mb-auto rounded-full bg-danger-100">
                    <i class="p-1 text-3xl text-white ph ph-book-open-text"></i>
                </div>
                <span class="text-2xl font-semibold text-danger-100">Informasi Metode Seleksi</span>
            </x-group>

            <x-stack class="px-2">
                <span class="font-semibold text-black">Seleksi Ujian Mandiri
                    <ol class="w-full px-5 font-normal list-decimal">
                        <li>Memilih Program Studi yang tersedia.</li>
                        <li>Dijadwalkan untuk ujian oleh pihak panitia, dimana pelaksanaan ujian
                            dapat bersifat daring ataupun luring.</li>
                        <li>Menunggu pengumuman kelulusan oleh pihak panitia.</li>
                        <li>Gunakan nomor telpon yang terkoneksi dengan applikasi WhatsApp agar
                            mudah
                            untuk dihubungi oleh pihak penyelenggara.</li>
                        <li>Mengunggah dokumen Yang Dibutuhkan.</li>
                    </ol>
            </x-stack>

            <x-stack class="px-2">
                <span class="font-semibold text-black">Seleksi Wawancara Hafidz Quran
                    <ol class="w-full px-5 font-normal list-decimal">
                        <li>Memilih program studi yang tersedia.</li>
                        <li>Dijadwalkan untuk ujian oleh pihak panitia, dimana pelaksanaan ujian
                            dapat bersifat daring (dalam jaringan).</li>
                        <li>Nomor Induk Kependudukan adalah 16 digit angka yang tertera pada Kartu
                            Tanda
                            Penduduk Anda.</li>
                        <li>Menunggu pengumuman Kelulusan oleh pihak panitia.</li>
                    </ol>
            </x-stack>

            <x-stack class="px-2">
                <span class="font-semibold text-black">Seleksi Jalur Prestasi Olahraga, Seni, dan
                    Keilmuan (POSK)
                    <ol class="w-full px-5 font-normal list-decimal">
                        <li>Memilih program studi yang tersedia.</li>
                        <li>Mengunggah dokumen prestasi olahraga, seni, dan Keilmuan (POSK).</li>
                        <li>Menunggu hasil evaluasi oleh pihak panitia.</li>
                        <li>Menunggu pengumuman kelulusan oleh pihak panitia.</li>
                        <li>Mengunggah dokumen Yang Dibutuhkan.</li>
                    </ol>
            </x-stack>

            <x-stack class="px-2">
                <span class="font-semibold text-black">Seleksi UTBK Nasional atau Mandiri
                    <ol class="w-full px-5 font-normal list-decimal">
                        <li>Memilih program studi yang tersedia.</li>
                        <li>Mengunggah dokumen nilai saringan nasional berbasis tes.</li>
                        <li>Menunggu hasil evaluasi oleh pihak panitia.</li>
                        <li>Gunakan nomor telepon yang terkoneksi dengan aplikasi WhatsApp agar
                            mudah
                            untuk dihubungi oleh pihak penyelenggara.</li>
                        <li>Menunggu pengumuman kelulusan oleh pihak panitia.</li>
                        <li>Mengunggah dokumen yang dibutuhkan.</li>
                    </ol>
            </x-stack>
        </x-stack>
    </x-base-modal>


    <x-base-modal
        title="Info"
        titleClass="bg-info-100"
        model="registrationConfirmation"
        size="3xl"
    >
        <x-stack
            x-data="{ checked: false }"
            class="w-full p-5 gap-y-3"
        >
            <x-group class="gap-x-3">
                <div class="flex p-2 mb-auto rounded-full bg-info-100">
                    <i class="p-1 text-3xl text-white ph ph-book-open-text"></i>
                </div>
                <x-stack class="flex-1">
                    <span class="text-2xl font-semibold text-info-100">Informasi Metode
                        Seleksi</span>
                    <span class="text-base-300">Cek kembali semua data yang kamu masukkan. Pastikan
                        semua data yang kamu masukkan sudah benar.</span>
                </x-stack>
            </x-group>

            <x-stack class="px-2">
                <span class="font-semibold text-black">Dengan Mengisikan Formulir Ini
                    <ol class="w-full px-5 font-normal list-decimal">
                        <li>Memilih Program Studi yang tersedia.</li>
                        <li>Dijadwalkan untuk ujian oleh pihak panitia, dimana pelaksanaan ujian
                            dapat bersifat daring (dalam jaringan).</li>
                        <li>Menunggu pengumuman kelulusan oleh pihak panitia.</li>
                    </ol>
            </x-stack>

            <x-group class="w-full">
                <x-input.checkbox
                    x-model="checked"
                    label="Dengan mencentang checkbox di sebelah, kamu mengonfirmasi pendaftaranmu di ITH dan siap untuk mengikuti semua proses seleksi."
                />
            </x-group>

            <x-group
                justify="end"
                class="w-full gap-x-3"
            >
                <x-button
                    x-on:click="registrationConfirmation = !registrationConfirmation"
                    class="bg-transparent border text-info-100 border-info-100 hover:bg-transparent"
                >
                    Batal
                </x-button>

                <x-button
                    x-bind:disabled="!checked"
                    wire:loading.attr="disabled"
                    wire:loading.class='hover:!bg-surface-200'
                    wire:target="register"
                    x-on:click.prevent="() => { 
                        $wire.register(postData)
                    }"
                >
                    <x-mini-loader wire:target="register" wire:loading />
                    Konfirmasi
                </x-button>
                
            
            </x-group>
        </x-stack>
    </x-base-modal>

</x-guest-layout>
