<x-user.operator-sm>

    <x-slot name="header">
        <x-group class="space-x-3">
            <a
                href="{{ route('operator.sm.verification') }}"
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
                <span class="text-3xl font-semibold text-primary">
                    Kontak Peserta
                </span>
                <form class="w-full">
                    <x-grid class="grid w-full grid-cols-2 max-md:grid-cols-1">
                        <x-stack class="w-full gap-y-10">
                            <x-record
                                degraded
                                label="Nomor Telefon"
                            >
                                {{ $candidate->contact->phone_number }}
                            </x-record>
                            <x-record
                                degraded
                                label="Alamat"
                            >
                                {{ $candidate->contact->address }}
                            </x-record>
                            <x-record
                                degraded
                                label="Provinsi"
                            >
                                {{ $candidate->contact->province() }}
                            </x-record>
                            <x-record
                                degraded
                                label="Kecamatan"
                            >
                                {{ $candidate->contact->subdistrict() }}
                            </x-record>
                        </x-stack>
                        <x-stack class="w-full gap-y-10">
                            <x-record
                                degraded
                                label="Email"
                            >
                                {{ $candidate->email }}
                            </x-record>
                            <x-group class="w-full">
                                <span class="w-1/2">
                                    <x-record
                                        degraded
                                        label="RT"
                                    >
                                        {{ $candidate->contact->rt }}
                                    </x-record>
                                </span>
                                <span class="w-1/2">
                                    <x-record
                                        degraded
                                        label="RW"
                                    >
                                        {{ $candidate->contact->rw }}
                                    </x-record>
                                </span>
                            </x-group>
                            <x-record
                                degraded
                                label="Kabupaten / Kota"
                            >
                                {{ $candidate->contact->district() }}
                            </x-record>
                            <x-record
                                degraded
                                label="Kelurahan"
                            >
                                {{ $candidate->contact->village() }}
                            </x-record>
                        </x-stack>
                    </x-grid>
                </form>

                <x-group
                    justify="between"
                    class="w-full"
                >
                    @php
                        $profileRoute = route('operator.sm.verification.profile', [
                            'id' => $candidate->id,
                        ]);
                        $kinshipRoute = route('operator.sm.verification.kinship', [
                            'id' => $candidate->id,
                        ]);
                    @endphp
                    <x-button
                        x-on:click="navigate('{{ $profileRoute }}')"
                        class="bg-transparent border border-primary"
                    >
                        <span class="text-primary">Kembali</span>
                    </x-button>
                    <x-button x-on:click="navigate('{{ $kinshipRoute }}')">Selanjutnya</x-button>
                </x-group>
            </x-stack>
        </x-box-wrapper>
    </x-stack>
</x-user.operator-sm>
