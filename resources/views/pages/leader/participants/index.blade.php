<x-user.leader x-data="{
    selected: {
        id: null,
    },
    showModal: false,
    show(id) {
        this.selected.id = id;
        this.showModal = true;
    },
}">
    <x-stack class="panel-root">
        <x-box-wrapper class="section-box">
            <x-text class="text-primary font-bold text-2xl md:text-3xl">
                Kelola Camaba
            </x-text>
        </x-box-wrapper>

        <x-box-wrapper class="section-box">

            <x-stack class="w-full space-y-3">
                <x-text class="font-bold text-primary text-xl md:text-2xl">
                    Daftar Camaba
                </x-text>
                <x-group
                    class="w-full border border-primary rounded-lg justify-between md:gap-3 px-3 py-2 font-bold"
                >
                    <x-text class="text-primary">
                        Jumlah Camaba
                    </x-text>
                    <span class="text-accent">
                        150
                    </span>
                </x-group>
                <livewire:tables.leader.participant-list />
            </x-stack>
        </x-box-wrapper>
    </x-stack>

    <x-base-modal
        model="showModal"
        title="Informasi Akun SSO"
        titleClass="bg-info-100"
    >
        <x-group class="w-full px-8 items-start space-x-4 md:space-x-8 py-4">
            <x-flex
                class="flex-shrink-0 h-20 w-20 rounded-full bg-info-100 text-center justify-center mb-auto"
            >
                <i class="ph ph-warning-circle text-white-fix text-5xl my-auto"></i>
            </x-flex>
            <x-stack class="flex-1 space-y-2">
                <span class="text-info-100 font-bold text-2xl">
                    Informasi Akun SSO
                </span>
                <span class="text-gray-200">
                    Akun SSO dari Mahasiswa akan muncul jika sudah membayar UKT Awal mereka.
                </span>

                <x-stack
                    class="w-full py-2"
                    x-data="{
                        showingPassword: false,
                    }"
                >
                    <x-record label="NIM / Username">
                        H071293
                    </x-record>

                    <x-record label="Password">
                        <x-group class="gap-2">
                            <span x-show="showingPassword">
                                123456
                            </span>
                            <span
                                class="pt-2"
                                x-show="!showingPassword"
                            >
                                ********
                            </span>

                            <x-button
                                class="bg-transparent text-primary p-0"
                                x-on:click="showingPassword = !showingPassword"
                            >
                                <i
                                    class="ph ph-eye"
                                    x-show="!showingPassword"
                                ></i>
                                <i
                                    class="ph ph-eye-slash"
                                    x-show="showingPassword"
                                ></i>
                            </x-button>
                        </x-group>
                    </x-record>
                </x-stack>
            </x-stack>
        </x-group>

        <x-group class="w-full justify-end p-3">
            <x-button
                class="bg-transparent text-info-100 border border-info-100 hover:bg-info-100 hover:text-white-fix px-3 gap-2 rounded-lg"
                x-on:click="close()"
            >
                <span>Tutup</span>
            </x-button>
        </x-group>
    </x-base-modal>
</x-user.leader>
