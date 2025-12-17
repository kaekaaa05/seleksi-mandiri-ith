<x-user.leader
    title="Tambah Camaba"
    x-data="{
        postData: {
            reg_number: '',
            national_std_iden_number: '',
            id_number: '',
            name: '',
            gender: '',
            religion: '',
            place_of_birth: '',
            date_of_birth: '',
            kip_status: '',
            kip_code: '',
            iden_card_id: '',
            school_origin: '',
            study_program: '',
            phone_number: '',
            email: '',
            province: '',
            district: '',
            sub_district: '',
            neighbourhood: '',
            address: '',
            rt: '',
            rw: '',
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
        toggleRemove($id) {
            this.selectedRelation = $id;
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
        $watch('postData.province', e => {
            $wire.setProvince(e)
        })
        $watch('postData.district', e => {
            $wire.setDistrict(e)
        })
        $watch('postData.sub_district', e => {
            $wire.setSubDistrict(e)
        })
    }"
>
    <x-slot name="header">
        <x-group class="space-x-3">
            <a
                href="{{ route('leader.masterdata.camaba') }}"
                wire:navigate
                class="hover:text-primary"
            >
                Camaba SNBP & SNBT
            </a>
            <span>/</span>
            <span class="font-bold text-accent">
                Tambah Camaba
            </span>
        </x-group>
    </x-slot>

    <x-stack class="panel-root">

        <x-box-wrapper class="section-box">
            <x-group
                class="w-full max-md:space-y-2 max-md:[&>*]:w-full min-h-12"
                justify="between"
            >
                <h1 class="text-3xl font-bold text-primary">
                    Tambah Camaba
                </h1>
            </x-group>
        </x-box-wrapper>

        <form
            class="w-full"
            x-ref="add_form"
            x-on:submit.prevent="$wire.save(postData)"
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
                            x-model="postData.reg_number"
                        />
                        <x-input.text
                            label="Nomor Induk Siswa Nasional"
                            placeholder="Nomor Induk Siswa Nasional"
                            class="w-full"
                            required
                            x-model="postData.national_std_iden_number"
                        />
                        <x-input.text
                            label="Nomor Induk Kependudukan (NIK)"
                            placeholder="Nomor Induk Kependudukan (NIK)"
                            class="w-full"
                            required
                            x-model="postData.id_number"
                        />
                        <x-input.text
                            label="Nama Lengkap"
                            placeholder="Nama Lengkap"
                            class="w-full"
                            required
                            x-model="postData.name"
                        />
                        <x-select
                            label="Jenis Kelamin"
                            placeholder="Jenis Kelamin"
                            required
                            :data="Options::gender()"
                            x-model="postData.gender"
                        />
                        <x-select
                            label="Agama"
                            placeholder="Agama"
                            required
                            :data="$religion"
                            x-model="postData.religion"
                        />
                        <x-input.text
                            label="Tempat Lahir"
                            placeholder="Tempat Lahir"
                            class="w-full"
                            required
                            x-model="postData.place_of_birth"
                        />
                        <x-input.date
                            label="Tanggal Lahir"
                            placeholder="Tanggal Lahir"
                            class="w-full"
                            required
                            x-model="postData.date_of_birth"
                        />
                        <x-select
                            label="Status Kartu Indonesia Pintar"
                            placeholder="Status Kartu Indonesia Pintar"
                            required
                            :data="[
                                ['value' => 'true', 'label' => 'Aktif'],
                                ['value' => 'false', 'label' => 'Tidak Aktif/Tidak Punya'],
                            ]"
                            x-model="postData.kip_status"
                        />
                        <x-input.text
                            label="Nomor Kartu Indonesia Pintar"
                            placeholder="Nomor Kartu Indonesia Pintar"
                            class="w-full"
                            x-model="postData.kip_code"
                        />
                        <x-select
                            label="Tanda Pengenal"
                            placeholder="Tanda Pengenal"
                            required
                            :data="$tanda_pengenal"
                            x-model="postData.iden_card_id"
                        />
                        <x-input.text
                            label="Sekolah Asal"
                            placeholder="Sekolah Asal"
                            class="w-full"
                            required
                            x-model="postData.school_origin"
                        />

                        <x-select
                            label="Jalur Masuk"
                            placeholder="Jalur Masuk"
                            required
                            :data="$type_of_registration"
                            x-model="postData.type_of_registration"
                        />
                        <x-select
                            label="Program Studi"
                            placeholder="Program Studi"
                            class="w-full"
                            required
                            :data="$study_programs"
                            x-model="postData.study_program"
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
                            x-model="postData.phone_number"
                        />
                        <x-input.text
                            label="Email"
                            placeholder="Email"
                            class="w-full"
                            required
                            x-model="postData.email"
                        />
                        <x-input.text
                            label="Alamat"
                            placeholder="Alamat"
                            class="w-full"
                            required
                            x-model="postData.address"
                        />
                        <x-group class="w-full lg:space-x-3 max-lg:space-y-7 [&>*]:lg:flex-1">
                            <x-input.text
                                label="RT"
                                placeholder="RT"
                                class="flex-1"
                                required
                                x-model="postData.rt"
                            />
                            <x-input.text
                                label="RW"
                                placeholder="RW"
                                class="flex-1"
                                required
                                x-model="postData.rw"
                            />
                        </x-group>
                        <x-select
                            label="Provinsi"
                            placeholder="Provinsi"
                            required
                            :data="$province"
                            x-model="postData.province"
                        />
                        <x-select
                            label="Kabupaten/Kota"
                            placeholder="Kabupaten/Kota"
                            required
                            :data="$district"
                            x-model="postData.district"
                        />
                        <x-select
                            label="Kecamatan"
                            placeholder="Kecamatan"
                            class="w-full"
                            required
                            :data="$subDistrict"
                            x-model="postData.sub_district"
                        />
                        <x-select
                            label="Kelurahan"
                            placeholder="Kelurahan"
                            required
                            :data="$village"
                            x-model="postData.neighbourhood"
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

                <x-button
                    class="button-outline"
                    x-on:click="createRelationModal = true"
                >
                    <i class="text-lg ph-bold ph-plus "></i>
                    <span>Tambah Kekerabatan</span>
                </x-button>

            </x-group>

            <livewire:tables.admin.masterdata.camaba.add
                :relations="$relations"
                :key="$relation_table_reactive"
            />

            <x-group class="justify-end w-full py-4">
                <x-button
                    class="px-4"
                    x-on:click="$refs.submit_button.click()"
                >
                    Simpan
                </x-button>
            </x-group>

        </x-box-wrapper>

    </x-stack>

    {{-- Modal-Modal --}}
    <x-modal.form
        title="Tambah Kekerabatan"
        submitLabel="Tambah"
        model="createRelationModal"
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
        submitLabel="Edit"
        model="editRelationModal"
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
        x-on:submit.prevent="$wire.delete(selected.id)"
    />

</x-user.leader>
