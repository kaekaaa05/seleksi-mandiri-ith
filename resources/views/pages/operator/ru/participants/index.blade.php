<x-user.operator-ru x-data="{
    showModal: false,
    selectedUser: null,
    showUser(userID) {
        this.selectedUser = userID;
        this.showModal = true;
    }
}">
    <x-stack class="panel-root">
        <x-box-wrapper class="section-box">
            <x-group
                justify="between"
                class="w-full"
            >
                <span class="text-3xl font-semibold text-primary">Kelola Camaba</span>
            </x-group>
        </x-box-wrapper>

        <x-box-wrapper class="section-box">

            <x-stack class="w-full gap-y-5">

                <span class="text-3xl font-semibold text-primary">Daftar Camaba</span>

                @livewire('tables.operator.ru.masterdata.listparticipant')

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

            <x-group class="w-full gap-x-3 justify-end">
                <x-button
                    x-on:click="close()"
                    class="bg-transparent border text-info-100 border-info-100 hover:bg-transparent"
                >
                    Tutup
                </x-button>
            </x-group>
        </x-stack>
    </x-base-modal>
</x-user.operator-ru>
