<x-user.operator-sm x-data="{
    showModal: false,
    selectedUser: null,
    showUser(userID) {
        this.selectedUser = userID
        this.showModal = true
    },
}">
    <x-stack class="w-full gap-y-3 max-md:p-7">
        <x-box-wrapper class="w-full p-10 shadow-xl">
            <span class="text-4xl font-semibold text-primary">Kelola Camaba</span>
        </x-box-wrapper>

        <x-box-wrapper class="w-full p-10 shadow-xl">
            <x-stack class="w-full gap-y-3">
                <span class="text-3xl font-semibold text-primary">Daftar Camaba</span>
                <x-group
                    class="w-full p-2 border-2 border-primary rounded-xl"
                    justify="between"
                >
                    <span class="font-semibold text-primary">Jumlah Camaba</span>
                    <span class="font-semibold text-accent-200">300</span>
                </x-group>
                @livewire('tables.operator.sm.masterdata.Listparticipant')
            </x-stack>
        </x-box-wrapper>
    </x-stack>

    <x-base-modal
        title="Informasi Akun SSO"
        titleClass="bg-info-100"
        model="showModal"
        size="xl"
    >
        <x-stack class="w-full p-3 gap-y-2">

            <x-group class="w-full gap-x-3">
                <div class="flex mb-auto rounded-full bg-info-100">
                    <i class="p-1 text-5xl text-white ph ph-warning-circle"></i>
                </div>
                <x-stack class="flex-1">
                    <span class="text-2xl text-info-100">Informasi Akun SSO</span>
                    <span class="text-md text-surface-300">
                        Akun SSO dari Mahasiswa akan muncul jika sudah membayar UKT Awal mereka.
                    </span>
                </x-stack>
            </x-group>

            <x-stack
                class="w-full mx-auto"
                x-data="{ username: 'P0912308', showPassword: true, password: 'test1234' }"
            >
                <x-record label="NIM / Username"><strong x-text="username"></strong></x-record>
                <template x-if=" !showPassword">
                    <x-record label="Password">
                        <x-group>
                            <strong x-text="password"></strong>
                            <x-button
                                x-on:click="showPassword = !showPassword"
                                class="p-1 bg-transparent"
                            >
                                <i class="text-xl ph ph-eye text-primary"></i>
                            </x-button>
                        </x-group>
                    </x-record>
                </template>
                <template x-if="showPassword">
                    <x-record label="Password">
                        <x-group>
                            <strong x-text="password.replace(/./g, '*')"></strong>
                            <x-button
                                x-on:click="showPassword = !showPassword"
                                class="p-1 bg-transparent"
                            >
                                <i class="text-xl ph ph-eye-closed text-primary"></i>
                            </x-button>
                        </x-group>
                    </x-record>
                </template>

            </x-stack>

            <x-group
                justify="end"
                class="w-full gap-x-3"
            >
                <x-button
                    x-on:click="close()"
                    class="bg-transparent border text-info-100 border-info-100 hover:bg-transparent"
                >
                    Tutup
                </x-button>


            </x-group>

        </x-stack>
    </x-base-modal>

</x-user.operator-sm>
