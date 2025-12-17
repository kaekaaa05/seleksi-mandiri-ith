<x-user.leader x-data="{
    createModal: false,
    editModal: false,
    deleteModal: false,
    selected: {
        id: null,
        name: null,
        nominal: null,
        paymentFor: null,
        status: null
    },
    toggleCreate() {
        this.createModal = !this.createModal;
    },
    edit(id, name, nominal, paymentFor, status) {
        this.selected.id = text(id);
        this.selected.name = text(name);
        this.selected.nominal = text(nominal);
        this.selected.paymentFor = text(paymentFor);
        this.selected.status = text(status);
        this.editModal = true;
    },
    remove(id) {
        this.selected.id = text(id);
        this.deleteModal = true;
    },
}">
    <x-stack class="panel-root">
        <x-box-wrapper class="section-box">
            <x-group class="w-full justify-between md:gap-3">
                <x-text class="text-primary font-bold text-2xl md:text-3xl">
                    Nominal Pembayaran
                </x-text>
                <x-button
                    class="bg-transparent border border-primary text-primary hover:text-white-fix hover:bg-primary rounded-lg px-3 gap-2"
                    x-on:click="toggleCreate()"
                >
                    <span>Tambah Nominal Pembayaran</span>
                    <i class="ph ph-plus text-xl"></i>
                </x-button>
            </x-group>
        </x-box-wrapper>

        <x-box-wrapper class="section-box">
            <livewire:tables.leader.references.nominal-list :key="$table_nominal" />
        </x-box-wrapper>
    </x-stack>

    <x-modal.form
        title="Tambah Nominal Pembayaran"
        model="createModal"
        x-data="{
            gol_name: null,
            nominal: null,
            paymentFor: null,
            status: null
        }"
        x-on:submit.prevent="() => {
            $wire.createNominal(gol_name, nominal, paymentFor, status)
            close()
        }"
    >
        <x-stack class="w-full space-y-3">
            <x-input.text
                label="Nama Golongan"
                placeholder="Nama Golongan"
                required
                x-model="gol_name"
            />
            <x-input.text
                label="Nominal"
                placeholder="Nominal"
                required
                x-model="nominal"
            />
            <x-select
                label="Jenis Pembayaran"
                placeholder="Pilih Jenis Pembayaran"
                required
                :data="$paymentFor"
                x-model="paymentFor"
            />
            <x-select
                label="Status"
                placeholder="Pilih Status"
                required
                :data="$status"
                x-model="status"
            />
        </x-stack>

    </x-modal.form>

    <x-modal.form
        title="Edit Nominal Pembayaran"
        model="editModal"
        x-data="{
            gol_name: selected.name,
            nominal: selected.nominal,
            paymentFor: selected.paymentFor,
            status: selected.status
        }"
        x-on:submit.prevent="() => {
            $wire.editNominal(selected.id, gol_name, nominal, paymentFor, status)
            close()
        }"
    >
        <x-stack class="w-full space-y-3">
            <x-input.text
                label="Nama Golongan"
                placeholder="Nama Golongan"
                required
                x-model="gol_name"
            />
            <x-input.text
                label="Nominal"
                placeholder="Nominal"
                required
                x-model="nominal"
            />
            <x-select
                label="Jenis Pembayaran"
                placeholder="Pilih Jenis Pembayaran"
                required
                :data="$paymentFor"
                x-model="paymentFor"
            />
            <x-select
                label="Status"
                placeholder="Pilih Status"
                required
                :data="$status"
                x-model="status"
            />
        </x-stack>
    </x-modal.form>

    <x-modal.delete
        title="Hapus Nominal Pembayaran"
        model="deleteModal"
        x-on:submit.prevent="() => {
            $wire.removeNominal(selected.id)
            close()
        }"
    />
</x-user.leader>
