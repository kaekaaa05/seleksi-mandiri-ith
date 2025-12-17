<x-user.operator-ru>

    <x-slot name="header">
        <x-group class="space-x-3">
            <a
                href="{{ route('operator.ru.verifications') }}"
                wire:navigate
                class="hover:text-primary"
            >
                Verifikasi Data
            </a>
            <span>/</span>
            <span class="font-bold text-accent">
                Detail Data Peserta
            </span>
        </x-group>
    </x-slot>

    <x-stack class="panel-root">
        <x-box-wrapper class="section-box">
            <x-group class="justify-between w-full md:gap-3">
                <span class="text-2xl font-semibold text-primary md:text-3xl">
                    Detail Data Peserta
                </span>
                <x-status.document :statusOf="$candidate" />
            </x-group>
        </x-box-wrapper>

        <x-box-wrapper class="section-box">

            <x-stack class="w-full gap-y-5">
                <span class="text-2xl font-semibold text-primary md:text-3xl">
                    Profil Peserta
                </span>

                <x-box-wrapper class="section-box">
                    <x-stack class="items-center w-full">
                        <span class="w-full text-2xl font-semibold text-start text-primary">Foto Camaba</span>
                        <div class="my-8 overflow-hidden rounded-full bg-accent-100">
                            @isset($candidate->profile->profile_picture)
                                <x-image
                                    src="{{ Reference::image($candidate->profile->profile_picture) }}"
                                    class="object-cover size-56"
                                />
                            @else
                                <i class="text-[12rem] ph ph-user text-white-fix"></i>
                            @endisset
                        </div>
                    </x-stack>
                </x-box-wrapper>

                <form class="w-full">
                    <x-grid class="grid w-full grid-cols-2 max-md:grid-cols-1">
                        <x-stack class="w-full gap-y-10">
                            <x-record
                                degraded
                                label="Nomor Kependudukan NIK"
                            >
                                {{ $candidate->profile->id_number }}
                            </x-record>
                            <x-record
                                degraded
                                label="Tempat Lahir"
                            >
                                {{ $candidate->profile->place_of_birth }}
                            </x-record>
                            <x-record
                                degraded
                                label="Jenis Kelamin"
                            >
                                {{ $candidate->profile->getGenderCustom() }}
                            </x-record>
                            <x-record
                                degraded
                                label="Agama"
                            >
                                {{ $candidate->profile->religion }}
                            </x-record>
                            <x-record
                                degraded
                                label="Jalur Masuk"
                            >
                                {{ $candidate->profile->typeOfRegistration->name }}
                            </x-record>
                            <x-record
                                degraded
                                label="Sekolah Asal"
                            >
                                {{ $candidate->profile->school_origin }}
                            </x-record>
                            <x-record
                                degraded
                                label="Nomor Kartu Indonesia Pintar"
                            >
                                {{ $candidate->profile->kip_code ? $candidate->profile->kip_code : "-" }}
                            </x-record>
                        </x-stack>
                        <x-stack class="w-full gap-y-10">
                            <x-record
                                degraded
                                label="Nama Lengkap"
                            >
                                {{ $candidate->name }}
                            </x-record>
                            <x-record
                                degraded
                                label="Tanggal Lahir"
                            >
                                {{ $candidate->profile->date_of_birth }}
                            </x-record>
                            <x-record
                                degraded
                                label="Tanda Pengenal"
                            >
                                {{ $candidate->profile->idenCard->name }}
                            </x-record>
                            <x-record
                                degraded
                                label="Program Studi"
                            >
                                {{ $candidate->profile->studyProgram1->name }}
                            </x-record>
                            <x-record
                                degraded
                                label="Nomor Registrasi"
                            >
                                {{ $candidate->profile->reg_number }}
                            </x-record>
                            <x-record
                                degraded
                                label="Nomor Induk Nasional"
                            >
                                {{ $candidate->profile->national_std_iden_number }}
                            </x-record>
                            <x-record
                                degraded
                                label="Status Kartu Indonesia Pintar"
                            >
                                {{ $candidate->profile->kipStatus() }}
                            </x-record>
                        </x-stack>
                    </x-grid>
                </form>

                <x-group
                    justify="end"
                    class="w-full"
                >
                    @php
                        $contactRoute = route('operator.ru.verifications.contact', [
                            'id' => $candidate->id,
                        ]);
                    @endphp
                    <x-button x-on:click="navigate('{{ $contactRoute }}')">Selanjutnya</x-button>
                </x-group>
            </x-stack>
        </x-box-wrapper>
    </x-stack>
</x-user.operator-ru>
