@php
    $data = [
        [
            'id' => 1,
            'kinship' => 'Ibu',
            'identityNumber' => '78232322',
            'name' => 'Aisyah',
            'birthPlace' => 'Mekah',
            'birthDate' => '17/09/1945',
            'gender' => 'Perempuan',
            'maritalStatus' => 'Menikah',
            'religion' => 'Islam',
            'salary' => 'Rp100.000.000.000 - Rp200.000.000.000',
            'occupation' => 'Wiraswasta',
            'status' => 'hidup',
        ],
        [
            'id' => 2,
            'kinship' => 'Ayah',
            'identityNumber' => '78232322',
            'name' => 'Muhammad Sumbul',
            'birthPlace' => 'Madinah',
            'birthDate' => '17/09/1945',
            'gender' => 'Laki-laki',
            'maritalStatus' => 'Menikah',
            'religion' => 'Islam',
            'salary' => 'Rp100.000.000.000 - Rp200.000.000.000',
            'occupation' => 'Wiraswasta',
            'status' => 'mati',
        ],
        [
            'id' => 3,
            'kinship' => 'Kakak',
            'identityNumber' => '78232322',
            'name' => 'Fatimah Azzahra',
            'birthPlace' => 'Madinah',
            'birthDate' => '17/09/1945',
            'gender' => 'Laki-laki',
            'maritalStatus' => 'Menikah',
            'religion' => 'Islam',
            'salary' => 'Rp100.000.000.000 - Rp200.000.000.000',
            'occupation' => 'Wiraswasta',
            'status' => 'hidup',
        ],
        [
            'id' => 4,
            'kinship' => 'Saudara',
            'identityNumber' => '78232322',
            'name' => 'Khalid Bin Walid',
            'birthPlace' => 'Hebron',
            'birthDate' => '17/09/1945',
            'gender' => 'Laki-laki',
            'maritalStatus' => 'Menikah',
            'religion' => 'Islam',
            'salary' => 'Rp100.000.000.000 - Rp200.000.000.000',
            'occupation' => 'Wiraswasta',
            'status' => 'hidup',
        ],
    ];

    $formattedData = array_map(
        function ($data, $index) {
            $statusClass =
                $data['status'] === 'hidup' ? 'ph-check text-success' : 'ph-x text-danger';

            return [
                'id' => $data['id'],
                'kinship' => $data['kinship'],
                'identityNumber' => $data['identityNumber'],
                'name' => $data['name'],
                'birthPlace' => $data['birthPlace'],
                'birthDate' => $data['birthDate'],
                'gender' => $data['gender'],
                'maritalStatus' => $data['maritalStatus'],
                'religion' => $data['religion'],
                'salary' => $data['salary'],
                'occupation' => $data['occupation'],
                'status' => Blade::render(
                    <<<HTML
                        <i class="ph $statusClass"></i>
                    HTML
                    ,
                ),
            ];
        },
        $data,
        array_keys($data),
    );

    $nextRoute = route('operator.ru.verifications.document', ['id' => $id]);
    $prevRoute = route('operator.ru.verifications.contact', ['id' => $id]);
@endphp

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
                <span class="text-3xl font-semibold text-primary">Kekerabatan</span>

                @livewire('tables.operator.ru.verification.kinship', ['id' => $id])
                <x-group
                    justify="between"
                    class="w-full"
                >

                    <x-button
                        x-on:click="navigate('{{ $prevRoute }}')"
                        class="bg-transparent border border-primary"
                    >
                        <span class="text-primary">Kembali</span>
                    </x-button>
                    <x-button x-on:click="navigate('{{ $nextRoute }}')">Selanjutnya</x-button>
                </x-group>
            </x-stack>
        </x-box-wrapper>
    </x-stack>
</x-user.operator-ru>
