<x-user.admin x-data="{
    postData: {
        id: '{{ $major->id ?? '' }}',
        image: '{{ $major->image ?? '' }}',
        majorCode: '{{ $major->code ?? '' }}',
        stdCode: '{{ $major->nim_code ?? '' }}',
        name: '{{ $major->name ?? '' }}',
        quota: '{{ $major->remaining_quota ?? '' }}',
        initial_quota: '{{ $major->real_initial_quota ?? '' }}',
    }
}">
    <x-slot name="header">
        <x-group class="space-x-2 [&>*]:select-none">
            <a
                class="hover:text-primary"
                href="{{ route('admin.references.majors') }}"
                wire:navigate>
                Program Studi
            </a>
            <span>
                /
            </span>
            <span class="font-bold text-accent">
                Tambah Konten
            </span>
        </x-group>
    </x-slot>

    <x-stack class="panel-root">
        <x-box-wrapper class="section-box">
            <x-group class="justify-between w-full md:gap-3">
                <x-group class="gap-4">
                    <x-button
                        class="gap-2 px-2 bg-transparent rounded-lg text-primary hover:text-white-fix hover:bg-primary"
                        x-on:click="navigate('{{ route('admin.references.majors') }}')">
                        <i class="text-2xl ph ph-arrow-left md:text-3xl"></i>
                    </x-button>
                    <x-text class="text-2xl font-bold text-primary md:text-3xl">
                        {{ $header }} Program Studi
                    </x-text>
                </x-group>
                <x-button
                    type="button"
                    class="gap-2 px-4 bg-transparent border max-sm:w-full text-success border-success hover:bg-success hover:text-white-fix"
                    x-on:click="$refs.submit_button.click()">
                    <i class="ph ph-check"></i>
                    <span>Simpan</span>
                </x-button>
            </x-group>
        </x-box-wrapper>

        <form
            class="w-full"
            x-on:submit.prevent="$wire.save(postData)">

            <x-box-wrapper class="section-box">

                <x-stack class="w-full space-y-4 md:space-y-6">
                    <x-input.file
                        label="Foto Program Studi (jpg, jpeg, png)"
                        accept="image/*"
                        wire:model="image"
                        viewable
                        :fileName="$imagePath" />

                    <x-input.text
                        label="Kode Program Studi"
                        placeholder="Kode program studi"
                        x-model="postData.majorCode"
                        required />
                    <x-input.text
                        label="Kode NIM"
                        placeholder="Kode NIM"
                        x-model="postData.stdCode"
                        required />
                    <x-input.text
                        label="Nama Program Studi"
                        placeholder="Nama program studi"
                        x-model="postData.name"
                        required />
                    <template x-if="postData.id">
                        <x-page-label
                            class="w-fit bg-success-300 text-black/60"
                            text="Sisa kuota akan terupdate otomatis ketika kuota awal diubah. Jangan mengubah Sisa Kuota dan Kuota Awal secara bersamaan! Cukup salah satu!" />
                    </template>
                    <template x-if="postData.id">
                        <x-input.text
                            label="Sisa Kouta"
                            placeholder="Masukkan Kouta"
                            required
                            x-model="postData.quota" />
                    </template>
                    <x-input.text
                        label="Kouta Awal"
                        placeholder="Masukkan Kouta"
                        required
                        x-model="postData.initial_quota" />
                </x-stack>
            </x-box-wrapper>

            <x-button
                class="hidden"
                type="submit"
                x-ref="submit_button" />

        </form>
    </x-stack>

</x-user.admin>
