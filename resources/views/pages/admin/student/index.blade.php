<x-user.admin>
    <x-stack class="w-full space-y-2 md:space-y-3">

        <x-box-wrapper class="px-3 sm:px-5 md:px-12 py-6 md:py-8 w-full md:rounded-xl">
            <x-group class="w-full justify-between gap-4">
                <x-text class="text-2xl font-bold text-primary md:text-3xl">
                    Kelola Mahasiswa
                </x-text>
                <div class="flex gap-2">
                    <x-button
                        class="bg-green-600 hover:bg-green-700 gap-3 text-white-fix px-3"
                        wire:target="checkPayment"
                        wire:loading.attr="disabled"
                        wire:loading.class='hover:!bg-surface-200'
                        x-on:click="$wire.checkPayment()"
                    >
                        <x-mini-loader wire:target="checkPayment" wire:loading />
                        <span>Cek Pembayaran Massal</span>
                    </x-button>
                    <x-button
                        class="bg-green-600 hover:bg-green-700 gap-3 text-white-fix px-3"
                        wire:target="exportExcelFilteredData"
                        wire:loading.attr="disabled"
                        wire:loading.class='hover:!bg-surface-200'
                        x-on:click="$wire.exportExcelFilteredData()"
                    >
                        <x-mini-loader wire:target="exportExcelFilteredData" wire:loading />
                        <i class="ph ph-file-xls text-2xl"></i>
                        <span>Export Data</span>
                    </x-button>
                    <x-button
                        class="bg-green-600 hover:bg-green-700 gap-3 text-white-fix px-3"
                        wire:target="exportToSiakad"
                        wire:loading.attr="disabled"
                        wire:loading.class='hover:!bg-surface-200'
                        x-on:click="$wire.exportToSiakad()"
                    >
                        <x-mini-loader wire:target="exportToSiakad" wire:loading />
                        <i class="ph ph-file-xls text-2xl"></i>
                        <span>Export Siakad</span>
                    </x-button>
                </div>
            </x-group>
        </x-box-wrapper>

        <x-box-wrapper class="px-3 sm:px-5 md:px-12 py-6 md:py-8 w-full md:rounded-xl">

            <x-stack class="w-full space-y-3">
                <x-group
                    class="w-full max-md:space-y-2 max-md:[&>*]:w-full min-h-12"
                    justify="between"
                >
                    <h1 class="font-bold text-2xl text-primary">
                        Daftar Mahasiswa
                    </h1>
                </x-group>

                <livewire:tables.shared.student-list
                    :key="$table_student_list"
                    studentType="ALL"
                />
            </x-stack>

        </x-box-wrapper>

    </x-stack>

</x-user.admin>
