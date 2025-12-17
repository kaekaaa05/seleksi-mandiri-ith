<x-user.leader
    x-data="{
        data: {
            phone_number: '{{ $participant->contact->phone_number }}',
            email: '{{ $participant->email }}',
            address: text('{{ htmlspecialchars($participant->contact->address) }}'),
            rt: '{{ $participant->contact->rt }}',
            rw: '{{ $participant->contact->rw }}',
            province: '{{ $participant->contact->province }}',
            district: '{{ $participant->contact->district }}',
            sub_district: '{{ $participant->contact->sub_district }}',
            neighbourhood: '{{ $participant->contact->neighbourhood }}',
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
    <x-slot name="header">
        <x-group class="space-x-2 [&>*]:select-none">
            <a
                class="hover:text-primary"
                href="{{ route('leader.verifications') }}"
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

                <x-box
                    class="w-full px-3 py-2 font-bold rounded-lg md:w-auto text-black-fix/60"
                    x-bind:class="'bg-warning-200'"
                >
                    Dokumen Belum Diverfikasi
                </x-box>
            </x-group>
        </x-box-wrapper>

        <x-box-wrapper class="section-box">
            <form
                class="w-full"
                x-on:submit.prevent="() => {
                    $wire.updateContact(data)
                }"
            >
                <x-stack class="w-full space-y-6">
                    <x-text class="text-xl font-bold text-primary md:text-2xl">
                        Kontak Peserta
                    </x-text>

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
                            placeholder="{{ $participant->contact->province_name ?? 'Provinsi'}}"
                            x-model="data.province"
                            :data="$provinces"
                        />

                        <x-select
                            label="Kabupaten / Kota"
                            placeholder="{{ $participant->contact->district_name ?? 'Kabupaten / Kota'}}"
                            x-model="data.district"
                            :data="$districts"
                        />

                        <x-select
                            label="Kecamatan"
                            placeholder="{{ $participant->contact->sub_district_name ?? 'Kecamatan'}}"
                            x-model="data.sub_district"
                            :data="$subdistricts"
                        />

                        <x-select
                            label="Kelurahan"
                            placeholder="{{ $participant->contact->neighbourhood_name ?? 'Kelurahan'}}"
                            x-model="data.neighbourhood"
                            :data="$villages"
                        />

                    </x-grid>

                    <x-group class="justify-between w-full md:pt-8">
                        <x-button
                            class="px-4 bg-transparent border rounded-lg text-primary border-primary hover:bg-primary hover:text-white-fix"
                            x-on:click="navigate('{{ route('leader.verifications.detail.profile', ['userID' => $userID]) }}')"
                        >
                            Kembali
                        </x-button>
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
</x-user.leader>
