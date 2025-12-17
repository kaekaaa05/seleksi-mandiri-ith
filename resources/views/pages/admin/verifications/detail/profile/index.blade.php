<x-user.admin x-data="{
    data: {
        id_number: '{{ $participant->profile->id_number }}',
        name: '{{ $participant->name }}',
        place_of_birth: '{{ $participant->profile->place_of_birth }}',
        date_of_birth: '{{ $participant->profile->date_of_birth }}',
        gender: '{{ $participant->profile->gender }}',
        type_of_registration_id: '{{ $participant->profile->type_of_registration_id }}',
        religion: '{{ $participant->profile->religion }}',
        iden_card_id: '{{ $participant->profile->iden_card_id }}',
        kip_status: '{{ $participant->profile->kip_status ? 'true' : 'false' }}',
        kip_code: '{{ $participant->profile->kip_code }}',
        school_origin: '{{ $participant->profile->school_origin }}',
        national_std_iden_number: '{{ $participant->profile->national_std_iden_number }}',
        study_program_id_1: '{{ $participant->profile->approved_study_program_id ?? $participant->profile->study_program_id_1 }}',
    }
}">
    <x-slot name="header">
        <x-group class="space-x-2 [&>*]:select-none">
            <a
                class="hover:text-primary"
                href="{{ route('admin.verifications') }}"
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

                <x-status.document :statusOf="$participant" />
            </x-group>
        </x-box-wrapper>

        <x-box-wrapper class="section-box">
            <form
                class="w-full"
                x-on:submit.prevent="() => {
                    $wire.updateProfile(data)
                }"
            >
                <x-stack class="w-full space-y-6">
                    <x-text class="text-xl font-bold text-primary md:text-2xl">
                        Profil Peserta
                    </x-text>

                    <x-box-wrapper class="section-box">
                        <x-stack class="items-center w-full">
                            <span class="w-full text-2xl font-semibold text-start text-primary">Foto Camaba</span>
                            <div class="my-8 overflow-hidden rounded-full bg-accent-100">
                                @isset($participant->profile->profile_picture)
                                    <x-image
                                        src="{{ Reference::image($participant->profile->profile_picture) }}"
                                        class="object-cover size-56"
                                    />
                                @else
                                    <i class="text-[12rem] ph ph-user text-white-fix"></i>
                                @endisset
                            </div>
                        </x-stack>
                    </x-box-wrapper>

                    <x-grid class="w-full gap-4 md:grid-cols-2 md:gap-8">
                        <x-input.text
                            label="Nomor Induk Kependudukan (NIK)"
                            placeholder="Nomor Induk Kependudukan (NIK)"
                            required
                            x-model="data.id_number"
                        />
                        <x-input.text
                            label="Nama Lengkap"
                            placeholder="Nama Lengkap"
                            required
                            x-model="data.name"
                        />
                        <x-input.text
                            label="Tempat Lahir"
                            placeholder="Tempat Lahir"
                            required
                            x-model="data.place_of_birth"
                        />
                        <x-input.date
                            label="Tanggal Lahir"
                            placeholder="Tanggal Lahir"
                            required
                            x-model="data.date_of_birth"
                        />
                        <x-select
                            label="Jenis Kelamin"
                            placeholder="Jenis Kelamin"
                            required
                            x-model='data.gender'
                            :data="Options::gender()"
                        />
                        <x-select
                            label="Tanda Pengenal"
                            placeholder="Tanda Pengenal"
                            x-model='data.iden_card_id'
                            :data="Options::idenCardType()"
                        />
                        <x-select
                            label="Agama"
                            placeholder="Agama"
                            required
                            x-model='data.religion'
                            :data="Options::religion()"
                        />
                        <x-select
                            label="Jalur Masuk"
                            placeholder="Jalur Masuk"
                            required
                            x-model='data.type_of_registration_id'
                            :data="Options::typeOfRegistration()"
                        />
                        <x-input.text
                            label="Nomor Kartu Indonesia Pintar"
                            placeholder="Nomor Kartu Indonesia Pintar"
                            x-model='data.kip_code'
                        />
                        <x-select
                            label="Status Kartu Indonesia Pintar"
                            placeholder="Status Kartu Indonesia Pintar"
                            required
                            x-model='data.kip_status'
                            :data="Options::kipStatus()"
                        />
                        <x-input.text
                            label="Sekolah Asal"
                            placeholder="Sekolah Asal"
                            required
                            x-model='data.school_origin'
                        />
                        <x-input.text
                            label="Nomor Induk Siswa Nasional (NISN)"
                            placeholder="Nomor Induk Siswa Nasional (NISN)"
                            required
                            x-model='data.national_std_iden_number'
                        />
                        <x-select
                            label="Lulus Pada Program Studi"
                            placeholder="Minat Program Studi"
                            required
                            x-model='data.study_program_id_1'
                            :data='Options::studyProgram()'
                        />

                    </x-grid>

                    <x-group class="justify-end w-full md:pt-8">
                        <x-button
                            class="px-4 rounded-lg"
                            type="submit"
                        >
                            Selanjutnya
                        </x-button>
                    </x-group>
                </x-stack>
            </form>
        </x-box-wrapper>
    </x-stack>
</x-user.admin>
