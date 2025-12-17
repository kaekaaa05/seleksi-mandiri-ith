<x-user.participant-ru>

    <x-stack class="gap-4 panel-root">

        <x-stack class="w-full gap-y-3">

            <x-page-title text="Pembayaran UKT" />

            @if ($user->documents != null && $user->documents->status != 'approved')
                <x-group
                    class="p-2 space-x-1 rounded-md bg-warning-100 text-warning-400 max-md:text-sm"
                >
                    <i class="text-xl ph ph-warning-circle max-md:hidden"></i>
                    <span>Silahkan lengkapi data pada menu Pembayaran UKT untuk mendapatkan jumlah
                        UKT
                        Anda.</span>
                </x-group>
            @endif
        </x-stack>

        <x-grid class="w-full gap-4 md:grid-cols-2">
            <x-box-wrapper class="section-box">
                <x-stack class="items-center w-full">
                    <span class="w-full text-2xl font-semibold text-start text-primary">Foto Camaba</span>
                    <div class="my-8 overflow-hidden rounded-full bg-accent-100">
                        @isset($user->profile->profile_picture)
                            <x-image
                                src="{{ Reference::image($user->profile->profile_picture) }}"
                                class="object-cover size-56"
                            />
                        @else
                            <i class="text-[12rem] ph ph-user text-white-fix"></i>
                        @endisset
                    </div>
                </x-stack>
            </x-box-wrapper>

            <x-box-wrapper class="section-box">
                <x-stack class="w-full">
                    <x-group class="justify-between w-full">
                        <span class="text-2xl font-semibold text-primary">
                            Data Diri Camaba
                        </span>
                        <x-button
                            x-on:click="() => { window.location.href='{{ route('participant.ru.payment') }}' }"
                            class="px-0 font-normal bg-transparent h-fit text-primary "
                        >
                            Selengkapnya >
                        </x-button>
                    </x-group>

                    <div class="w-full py-4 space-y-5 text-black">
                        <x-record label="NISN">
                            {{ $user->profile->national_std_iden_number }}
                        </x-record>
                        <x-record label="Kode Peserta">
                            {{ $user->profile->reg_number }}
                        </x-record>
                        <x-record label="Nama Lengkap">
                            {{ $user->name }}
                        </x-record>
                        <x-record label="NIK">
                            {{ $user->profile->id_number }}
                        </x-record>
                        <x-record label="Nomor Telefon">
                            {{ $user->contact->phone_number }}
                        </x-record>
                        <x-record label="Email">
                            {{ $user->email }}
                        </x-record>
                        <x-record label="Program Studi">
                            {{ $user->profile->studyProgram1->name }}
                        </x-record>
                    </div>
                </x-stack>
            </x-box-wrapper>
        </x-grid>
    </x-stack>

</x-user.participant-ru>
