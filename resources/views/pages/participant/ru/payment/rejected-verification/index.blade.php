<x-user.participant-ru x-data="{ opened: false }">

    <x-stack class="panel-root gap-3">

        <x-page-title text="Pembayaran UKT" />

        <x-stack class="w-full gap-y-2">
            {{-- <x-page-label
                text="Batas waktu untuk melengkapi data dan pembayaran UKT awal adalah
                28 Januari  2024."
            >
            </x-page-label> --}}
        </x-stack>

        <x-stack class="w-full items-center space-y-10 max-md:pb-8">
            <x-stack class="items-center space-y-2">
                <i class="ph ph-prohibit text-[10rem] text-danger-100"></i>
                <span class="text-xl font-bold text-danger-100">
                    Data Kamu Ditolak
                </span>
            </x-stack>
        </x-stack>

        <x-box-wrapper class="w-full max-w-md p-5 mx-auto border bg-info-100/20 border-info-100">
            <x-stack class="items-center space-y-2 text-center">
                <span class="text-xl font-semibold text-info-300">Catatan: </span>
                <span class="font-normal text-black">
                    {{ $user->documents->feedback }}
                </span>
            </x-stack>
        </x-box-wrapper>

        <x-stack class="w-full items-center">
            <x-button
                class="bg-transparent border text-danger-300 border-danger-300 hover:bg-danger-300 hover:text-white"
                x-on:click="opened = !opened"
            >
                Ubah Data
            </x-button>
        </x-stack>

    </x-stack>
    <x-base-modal
        title="Ubah Data"
        titleClass="bg-danger-100"
        model="opened"
    >
        <x-stack
            x-data="{
                checked: false,
            }"
            class="w-full p-3 gap-y-2 md:px-10"
        >

            <x-group class="w-full gap-x-3">
                <div class="flex mb-auto rounded-full bg-danger-100">
                    <i class="p-1 text-5xl text-white ph ph-warning-circle"></i>
                </div>
                <x-stack>
                    <span class="text-2xl text-danger-100">Konfirmasi Ubah Data</span>
                    <x-stack class="text-gray-400 text-md">
                        <span>
                            Jika kamu menekan ubah, maka permintaan yang dikirimkan
                        </span>
                        <span>sebelumnya akan dibatalkan.</span>
                    </x-stack>
                </x-stack>
            </x-group>

            <x-group class="w-full gap-x-2">
                <x-input.checkbox
                    x-model="checked"
                    label="Saya telah mengecek ulang data saya dan memastikan bahwa semuanya benar."
                />
            </x-group>

            <x-group class="w-full gap-x-3 justify-end">
                <x-button
                    x-on:click="close()"
                    class="bg-transparent border text-danger-100 border-danger-100 hover:bg-danger-100 hover:text-white-fix"
                >
                    Batal
                </x-button>

                <x-button
                    x-on:click="navigate('{{ route('participant.ru.payment.document') }}')"
                    x-bind:disabled="!checked"
                >
                    Submit
                </x-button>
            </x-group>
        </x-stack>
    </x-base-modal>
</x-user.participant-ru>
