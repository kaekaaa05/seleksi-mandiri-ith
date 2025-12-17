<x-user.leader
    title="Edit Camaba"
    x-data="{
        user: {
            reg_number: '{{ $user->profile->reg_number }}',
            national_std_iden_number: '{{ $user->profile->national_std_iden_number }}',
            id_number: '{{ $user->profile->id_number }}',
            name: text('{{ htmlspecialchars($user->name) }}'),
            gender: '{{ $user->profile->gender }}',
            religion: '{{ $user->profile->religion }}',
            place_of_birth: '{{ $user->profile->place_of_birth }}',
            date_of_birth: '{{ $user->profile->date_of_birth }}',
            kip_status: '{{ $user->profile->kip_status ? 'true' : 'false' }}',
            kip_code: '{{ $user->profile->kip_code }}',
            iden_card_id: '{{ $user->profile->iden_card_id }}',
            school_origin: '{{ $user->profile->school_origin }}',
            study_program: '{{ $user->profile->study_program_id_1 }}',
            phone_number: '{{ $user->contact->phone_number }}',
            email: '{{ $user->email }}',
            province: '{{ $user->contact->province }}',
            district: '{{ $user->contact->district }}',
            sub_district: '{{ $user->contact->sub_district }}',
            neighbourhood: '{{ $user->contact->neighbourhood }}',
            address: text('{{ htmlspecialchars($user->contact->address) }}'),
            type_of_registration: '{{ $user->profile->type_of_registration_id }}',
            rt: '{{ $user->contact->rt }}',
            rw: '{{ $user->contact->rw }}',
        },
        relation: {
            index: '',
            relatives_type: '',
            id_number: '',
            name: '',
            place_of_birth: '',
            date_of_birth: '',
            gender: '',
            marital_status: '',
            religion: '',
            monthly_income: '',
            profession: '',
            is_alive: '',
        },
    
        createRelationModal: false,
        deleteRelationModal: false,
        editRelationModal: false,

        deletedId: null,    
        toggleRemove($id) {
            this.deletedId = $id;
            this.deleteRelationModal = !this.deleteRelationModal;
        },

        toggleEdit(
            index,
            relatives_type,
            id_number,
            name,
            place_of_birth,
            date_of_birth,
            gender,
            marital_status,
            religion,
            monthly_income,
            profession,
            is_alive
        ) {
            this.relation.index = index;
            this.relation.relatives_type = relatives_type;
            this.relation.id_number = id_number;
            this.relation.name = name;
            this.relation.place_of_birth = place_of_birth;
            this.relation.date_of_birth = date_of_birth;
            this.relation.gender = gender;
            this.relation.marital_status = marital_status;
            this.relation.religion = religion;
            this.relation.monthly_income = monthly_income;
            this.relation.profession = profession;
            this.relation.is_alive = is_alive;
            this.editRelationModal = !this.editRelationModal;
        },
    
    }"
    x-init="() => {
        $watch('user.province', e => {
            $wire.setProvince(e)
        })
        $watch('user.district', e => {
            $wire.setDistrict(e)
        })
        $watch('user.sub_district', e => {
            $wire.setSubDistrict(e)
        })
    }"
>
    <x-slot name="header">
        <x-group class="space-x-3">
            <a
                href="{{ route('leader.masterdata.camaba') }}"
                class="hover:text-primary"
                wire:navigate
            >
                Camaba SNBP & SNBT
            </a>
            <span>/</span>
            <span class="font-bold text-accent">
                Edit Camaba
            </span>
        </x-group>
    </x-slot>

    <x-stack class="panel-root">

        <x-box-wrapper
            class="section-box"
            x-data="{
                changePassword: false
            }"
        >

            <x-group class="w-full max-md:space-y-2 max-md:[&>*]:w-full min-h-12 justify-between">

                <h1 class="text-3xl font-bold text-primary">
                    Edit Camaba
                </h1>

                {{-- <x-button
                    class="px-4 space-x-3 bg-transparent border text-danger-100 hover:bg-danger-100 hover:text-white-fix"
                    x-on:click="changePassword = true"
                    x-show="!changePassword"
                    x-bind:class="user.NewPassword.length > 0 ? 'border-warning text-warning' :
                        'border-danger-100'"
                >
                    <x-text
                        x-text="user.NewPassword.length > 0 ? 'Password Akan Diubah' : 'Ubah Password'"
                    />
                    <i class="ph-bold ph-lock"></i>
                </x-button> --}}

                {{-- <form
                    class="flex items-end gap-3"
                    x-show="changePassword"
                    x-transition:enter="transition ease-in duration-300"
                    x-transition:enter-start="opacity-0 transform scale-95"
                    x-transition:enter-end="opacity-100 transform scale-100"
                    x-on:submit.prevent
                >
                    <x-input.password
                        label="Password"
                        placeholder="Kosongkan jika tidak diubah"
                        title="Kosongkan jika tidak ingin mengubah password."
                        class="flex-1"
                        x-model="user.NewPassword"
                    />
                    <x-button
                        x-on:click="changePassword = false"
                        class="px-4 md:rounded-lg"
                        type="submit"
                    >
                        Sembunyikan
                    </x-button>
                </form> --}}

            </x-group>

        </x-box-wrapper>

        <form
            class="w-full"
            x-on:submit.prevent="() => {
                $wire.save(user)
                close()
            }"
        >

            <x-box-wrapper class="section-box">

                <x-stack class="w-full pt-3 pb-5 space-y-6">

                    <h1 class="text-2xl font-bold text-primary">
                        Profil Camaba
                    </h1>

                    <x-grid class="w-full gap-3 md:grid-cols-2 md:gap-6">
                        <x-input.text
                            label="Nomor Registrasi"
                            placeholder="Nomor Registrasi"
                            class="w-full"
                            required
                            x-model="user.reg_number"
                            disabled
                        />
                        <x-input.text
                            label="Nomor Induk Siswa Nasional"
                            placeholder="Nomor Induk Siswa Nasional"
                            class="w-full"
                            required
                            x-model="user.national_std_iden_number"
                            disabled
                        />
                        <x-input.text
                            label="Nomor Induk Kependudukan (NIK)"
                            placeholder="Nomor Induk Kependudukan (NIK)"
                            class="w-full"
                            required
                            x-model="user.id_number"
                            disabled
                        />
                        <x-input.text
                            label="Nama Lengkap"
                            placeholder="Nama Lengkap"
                            class="w-full"
                            required
                            x-model="user.name"
                            disabled
                        />
                        <x-select
                            label="Jenis Kelamin"
                            placeholder="Jenis Kelamin"
                            required
                            :data="Options::gender()"
                            x-model="user.gender"
                            disabled
                        />
                        <x-select
                            label="Agama"
                            placeholder="Agama"
                            required
                            :data="Options::religion()"
                            x-model="user.religion"
                            disabled
                        />
                        <x-input.text
                            label="Tempat Lahir"
                            placeholder="Tempat Lahir"
                            class="w-full"
                            required
                            x-model="user.place_of_birth"
                            disabled
                        />
                        <x-input.date
                            label="Tanggal Lahir"
                            placeholder="Tanggal Lahir"
                            class="w-full"
                            required
                            x-model="user.date_of_birth"
                            disabled
                        />
                        <x-select
                            label="Status Kartu Indonesia Pintar"
                            placeholder="Status Kartu Indonesia Pintar"
                            required
                            disabled
                            :data="[
                                [
                                    'value' => 'true',
                                    'label' => 'Ya'
                                ],
                                [
                                    'value' => 'false',
                                    'label' => 'Tidak'
                                ]
                            ]"
                            x-model="user.kip_status"
                        />
                        <x-input.text
                            label="Nomor Kartu Indonesia Pintar"
                            placeholder="Nomor Kartu Indonesia Pintar"
                            class="w-full"
                            x-model="user.kip_code"
                            disabled
                        />
                        <x-select
                            label="Tanda Pengenal"
                            placeholder="Tanda Pengenal"
                            required
                            :data="Options::idenCardType()"
                            x-model="user.iden_card_id"
                            disabled
                        />
                        <x-input.text
                            label="Sekolah Asal"
                            placeholder="Sekolah Asal"
                            class="w-full"
                            required
                            x-model="user.school_origin"
                            disabled
                        />

                        <x-select
                            label="Jalur Masuk"
                            placeholder="Jalur Masuk"
                            required
                            :data="Options::typeOfRuRegistration()"
                            x-model="user.type_of_registration"
                            disabled
                        />
                        <x-select
                            label="Program Studi"
                            placeholder="Program Studi"
                            class="w-full"
                            required
                            :data="Options::studyProgram()"
                            x-model="user.study_program"
                            disabled
                        />
                    </x-grid>

                    <h1 class="pt-3 text-2xl font-bold text-primary">
                        Kontak Camaba
                    </h1>

                    <x-grid class="w-full gap-3 md:grid-cols-2 md:gap-6">
                        <x-input.text
                            label="Nomor Telepon"
                            placeholder="Nomor Telepon"
                            class="w-full"
                            required
                            x-model="user.phone_number"
                            disabled
                        />
                        <x-input.text
                            label="Email"
                            placeholder="Email"
                            class="w-full"
                            required
                            x-model="user.email"
                            disabled
                        />
                        <x-input.text
                            label="Alamat"
                            placeholder="Alamat"
                            class="w-full"
                            required
                            x-model="user.address"
                            disabled
                        />
                        <x-group class="w-full lg:space-x-3 max-lg:space-y-7 [&>*]:lg:flex-1">
                            <x-input.text
                                label="RT"
                                placeholder="RT"
                                class="flex-1"
                                required
                                x-model="user.rt"
                                disabled
                            />
                            <x-input.text
                                label="RW"
                                placeholder="RW"
                                class="flex-1"
                                required
                                x-model="user.rw"
                                disabled
                            />
                        </x-group>
                        <x-select
                            label="Provinsi"
                            placeholder="{{ $user->contact->province_name ?? 'Provinsi'}}"
                            :data="$province"
                            x-model="user.province"
                            disabled
                        />

                        <x-select
                            label="Kabupaten/Kota"
                            placeholder="{{ $user->contact->district_name ?? 'Kabupaten / Kota'}}"
                            :data="$district"
                            x-model="user.district"
                            disabled
                        />
                        <x-select
                            label="Kecamatan"
                            placeholder="{{ $user->contact->sub_district_name ?? 'Kecamatan'}}"
                            class="w-full"
                            :data="$subDistrict"
                            x-model="user.sub_district"
                            disabled
                        />
                        <x-select
                            label="Kelurahan"
                            placeholder="{{ $user->contact->neighbourhood_name ?? 'Kelurahan'}}"
                            :data="$village"
                            x-model="user.neighbourhood"
                            disabled
                        />
                    </x-grid>

                </x-stack>

            </x-box-wrapper>

            <x-button
                class="hidden"
                type="submit"
                x-ref="submit_button"
            />

        </form>

        <x-box-wrapper class="space-y-3 section-box">

            <x-group class="justify-between w-full">

                <h1 class="pt-3 text-2xl font-bold text-primary">
                    Kekerabatan
                </h1>

                {{-- <x-button
                    class="px-3 space-x-3 bg-transparent border rounded-lg hover:bg-primary-100 text-primary border-primary hover:text-white-fix"
                    x-on:click="createRelationModal = true"
                >
                    <i class="text-lg ph-bold ph-plus "></i>
                    <span>Tambah Kekerabatan</span>
                </x-button> --}}

            </x-group>

            <livewire:tables.leader.masterdata.camaba.edit
                :relations="$relations"
                :key="$relation_table_reactive"
            />


            {{-- <x-group class="justify-end w-full py-4">
                <x-button
                    class="px-4"
                    x-on:click="$refs.submit_button.click()"
                >
                    Simpan
                </x-button>
            </x-group> --}}

        </x-box-wrapper>
    </x-stack>

    <x-modal.form
        title="Tambah Kekerabatan"
        submitLabel="Tambah"
        model="createRelationModal"
        noBackdropClose="true"
        x-on:submit.prevent="() => {
            $wire.addRelative(relation)
            close()
        }"
    >
        <x-grid class="w-full gap-2 md:gap-4 md:grid-cols-2">

            <x-select
                label="Kekerabatan"
                placeholder="Pilih Kekerabatan"
                class="w-full"
                :data="Options::relatives()"
                x-model="relation.relatives_type"
                required
            />

            <x-input.text
                label="Nama"
                placeholder="Nama"
                class="w-full"
                x-model="relation.name"
                required
            />

            <x-input.text
                label="Nomor Induk Kependudukan (NIK)"
                placeholder="Nomor Induk Kependudukan (NIK)"
                class="w-full"
                x-model="relation.id_number"
                required
            />

            <x-select
                label="Jenis Kelamin"
                placeholder="Jenis Kelamin"
                class="w-full"
                x-model="relation.gender"
                required
                :data="Options::gender()"
            />

            <x-input.text
                label="Tempat Lahir"
                placeholder="Tempat Lahir"
                class="w-full"
                x-model="relation.place_of_birth"
                required
            />

            <x-input.date
                label="Tanggal Lahir"
                placeholder="Tanggal Lahir"
                class="w-full"
                x-model="relation.date_of_birth"
                required
            />

            <x-select
                label="Status Pernikahan"
                placeholder="Pilih Status Pernikahan"
                class="w-full"
                x-model="relation.marital_status"
                required
                :data="Options::maritalStatus()"
            />

            <x-select
                label="Agama"
                placeholder="Pilih Agama"
                class="w-full"
                x-model="relation.religion"
                required
                :data="Options::religion()"
            />

            <x-select
                label="Pendapatan per Bulan"
                placeholder="Pilih Pendapatan"
                class="w-full"
                x-model="relation.monthly_income"
                required
                :data="Options::monthlyIncome()"
            />

            <x-select
                label="Hidup"
                placeholder="Pilih Status"
                class="w-full"
                x-model="relation.is_alive"
                required
                :data="Options::aliveStatus()"
            />

            <x-select
                label="Profesi"
                placeholder="Pilih Profesi"
                class="w-full"
                x-model="relation.profession"
                required
                :data="Options::profession()"
            />
        </x-grid>

    </x-modal.form>


    <x-modal.form
        title="Edit Kekerabatan"
        submitLabel="Simpan"
        model="editRelationModal"
        noBackdropClose="true"
        x-on:submit.prevent="() => {
            $wire.editRelative(relation)
            close()
        }"
    >

        <x-grid class="w-full gap-2 md:gap-4 md:grid-cols-2">

            <x-select
                label="Kekerabatan"
                placeholder="Pilih Kekerabatan"
                class="w-full"
                :data="Options::relatives()"
                x-model="relation.relatives_type"
                required
            />

            <x-input.text
                label="Nama"
                placeholder="Nama"
                class="w-full"
                x-model="relation.name"
                required
            />

            <x-input.text
                label="Nomor Induk Kependudukan (NIK)"
                placeholder="Nomor Induk Kependudukan (NIK)"
                class="w-full"
                x-model="relation.id_number"
                required
            />

            <x-select
                label="Jenis Kelamin"
                placeholder="Jenis Kelamin"
                class="w-full"
                x-model="relation.gender"
                required
                :data="Options::gender()"
            />

            <x-input.text
                label="Tempat Lahir"
                placeholder="Tempat Lahir"
                class="w-full"
                x-model="relation.place_of_birth"
                required
            />

            <x-input.date
                label="Tanggal Lahir"
                placeholder="Tanggal Lahir"
                class="w-full"
                x-model="relation.date_of_birth"
                required
            />

            <x-select
                label="Status Pernikahan"
                placeholder="Pilih Status Pernikahan"
                class="w-full"
                x-model="relation.marital_status"
                required
                :data="Options::maritalStatus()"
            />

            <x-select
                label="Agama"
                placeholder="Pilih Agama"
                class="w-full"
                x-model="relation.religion"
                required
                :data="Options::religion()"
            />

            <x-select
                label="Pendapatan per Bulan"
                placeholder="Pilih Pendapatan"
                class="w-full"
                x-model="relation.monthly_income"
                required
                :data="Options::monthlyIncome()"
            />

            <x-select
                label="Hidup"
                placeholder="Pilih Status"
                class="w-full"
                x-model="relation.is_alive"
                required
                :data="Options::aliveStatus()"
            />

            <x-select
                label="Profesi"
                placeholder="Pilih Profesi"
                class="w-full"
                x-model="relation.profession"
                required
                :data="Options::profession()"
            />
        </x-grid>

    </x-modal.form>

    <x-modal.delete
        title="Hapus Kekerabatan"
        submitLabel="Hapus"
        model="deleteRelationModal"
        x-on:submit.prevent="() => {
            $wire.deleteRelative(deletedId)
            close()
        }"
    />

</x-user.leader>
