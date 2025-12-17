<x-user.operator-sm x-data="{}">
    <x-stack class="panel-root">

        <x-box-wrapper class="section-box">
            <x-group class="justify-between w-full gap-4">
                <x-text class="text-2xl font-bold text-primary md:text-3xl">
                    Seleksi Mandiri (UTBK, POSK dan Hafidz)
                </x-text>
                <div class="flex gap-2">
                    <x-button
                        class="gap-3 px-3 bg-green-600 hover:bg-green-700 text-white-fix"
                        x-on:click="$wire.export()"
                    >
                        <i class="text-2xl ph ph-file-xls"></i>
                        <span>Export Data</span>
                    </x-button>
                </div>
            </x-group>
        </x-box-wrapper>

        <x-box-wrapper class="section-box">

            <x-stack class="w-full space-y-3">

                <livewire:tables.operator.sm.verification.registrationDocuments />
            </x-stack>
        </x-box-wrapper>

    </x-stack>
</x-user.operator-sm>
