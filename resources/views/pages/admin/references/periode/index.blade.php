<x-user.admin x-data="{
    createModal: false,
    editModal: false,
    deleteModal: false,
    selected: {
        id: null,
        name: null,
        registration_start_date: null,
        registration_end_date: null,
        exam_payment_start_date: null,
        exam_payment_end_date: null,
        document_submission_start_date: null,
        document_submission_end_date: null,
        tuition_payment_start_date: null,
        tuition_payment_end_date: null,
        disprove_payment_start_date: null,
        disprove_payment_end_date: null,
        type: null,
        wave: null,
        national_registration_reference: null,
    },
    toggleCreate() {
        this.createModal = !this.createModal;
        this.selected = {
            id: null,
            name: null,
            registration_start_date: null,
            registration_end_date: null,
            exam_payment_start_date: null,
            exam_payment_end_date: null,
            document_submission_start_date: null,
            document_submission_end_date: null,
            tuition_payment_start_date: null,
            tuition_payment_end_date: null,
            disprove_payment_start_date: null,
            disprove_payment_end_date: null,
            type: null,
            wave: null,
            national_registration_reference: null
        };
    },
    toggleEdit(id,name,type,registration_start_date,registration_end_date,exam_payment_start_date,exam_payment_end_date,document_submission_start_date,document_submission_end_date,tuition_payment_start_date,tuition_payment_end_date,disprove_payment_start_date,disprove_payment_end_date, wave, national_registration_reference) {
        this.editModal = !this.editModal;
        this.selected = {
            id: id,
            name: name,
            registration_start_date: registration_start_date,
            registration_end_date: registration_end_date,
            exam_payment_start_date: exam_payment_start_date,
            exam_payment_end_date: exam_payment_end_date,
            document_submission_start_date: document_submission_start_date,
            document_submission_end_date: document_submission_end_date,
            tuition_payment_start_date: tuition_payment_start_date,
            tuition_payment_end_date: tuition_payment_end_date,
            disprove_payment_start_date: disprove_payment_start_date,
            disprove_payment_end_date: disprove_payment_end_date,
            type: type,
            wave: wave,
            national_registration_reference: national_registration_reference
        }
    },
    toggleDelete(id) {
        this.deleteModal = !this.deleteModal;
        this.selected = {
            id: id,
            name: null,
            registration_start_date: null,
            registration_end_date: null,
            exam_payment_start_date: null,
            exam_payment_end_date: null,
            document_submission_start_date: null,
            document_submission_end_date: null,
            tuition_payment_start_date: null,
            tuition_payment_end_date: null,
            disprove_payment_start_date: null,
            disprove_payment_end_date: null,
            type: null
        }
    }
}">
    <x-stack class="panel-root">
        <x-box-wrapper class="section-box">
            <x-group class="justify-between w-full md:gap-3">
                <x-text class="text-2xl font-bold text-primary md:text-3xl">
                    Periode Pendafataran
                </x-text>
                <x-button
                    class="gap-2 px-3 bg-transparent border rounded-lg border-primary text-primary hover:text-white-fix hover:bg-primary"
                    x-on:click="toggleCreate()">
                    <span>Tambah Periode Pendaftaran</span>
                    <i class="text-xl ph ph-plus"></i>
                </x-button>
            </x-group>
        </x-box-wrapper>

        <x-box-wrapper class="section-box">
            <livewire:tables.admin.references.periode-list :key='$aTable' />
        </x-box-wrapper>
    </x-stack>


    <x-modal.form
        title="Tambah Periode"
        model="createModal"
        x-on:submit.prevent="() => {
            $wire.save(selected)
            close()
        }">
        <x-stack class="w-full space-y-3">
            <x-select
                label="Jenis Periode"
                placeholder="Jenis Periode"
                :data="$options"
                x-model="selected.type"
                required />
            <template x-if="selected.type === 'Jalur Nasional'">
                <x-select
                    label="Jenis Periode Jalur Nasional"
                    placeholder="Jenis Periode Jalur Nasional"
                    x-model="selected.national_registration_reference"
                    :data="$nationalRegistrationPath"
                    required />
            </template>
            <template x-if="selected.type === 'Jalur Mandiri'">
                <x-grid class="w-full gap-y-4 md:gap-x-5 md:grid-cols-2">
                    <x-input.text
                        label="Gelombang"
                        placeholder="1, 2, 3, ...."
                        x-model="selected.wave"
                        required />
                    <x-input.date
                        label="Awal Registrasi"
                        placeholder="Awal Registrasi"
                        x-model="selected.registration_start_date"
                        required />
                    <x-input.date
                        label="Batas Akhir Registrasi"
                        placeholder="Batas Akhir Registrasi"
                        x-model="selected.registration_end_date"
                        required />
                    <x-input.date
                        label="Awal Pembayaran Uang Pendaftaran"
                        placeholder="Awal Pembayaran Uang Pendaftaran"
                        x-model="selected.exam_payment_start_date"
                        required />
                    <x-input.date
                        label="Batas Akhir Pembayaran Uang Pendaftaran"
                        placeholder="Batas Akhir Pembayaran Uang Pendaftaran"
                        x-model="selected.exam_payment_end_date"
                        required />
                </x-grid>
            </template>
            <x-grid class="w-full gap-y-4 md:gap-x-5 md:grid-cols-2">
                <x-input.date
                    label="Awal Registrasi Ulang"
                    placeholder="Awal Registrasi Ulang"
                    x-model="selected.document_submission_start_date"
                    required />
                <x-input.date
                    label="Batas Akhir Registrasi Ulang"
                    placeholder="Batas Akhir Registrasi Ulang"
                    x-model="selected.document_submission_end_date"
                    required />
                <x-input.date
                    label="Awal Pembayaran UKT"
                    placeholder="Awal Pembayaran UKT"
                    x-model="selected.tuition_payment_start_date"
                    required />
                <x-input.date
                    label="Batas Akhir Pembayaran UKT"
                    placeholder="Batas Akhir Pembayaran UKT"
                    x-model="selected.tuition_payment_end_date"
                    required />
                <x-input.date
                    label="Awal Sanggah UKT"
                    placeholder="Awal Sanggah UKT"
                    x-model="selected.disprove_payment_start_date"
                    required />
                <x-input.date
                    label="Batas Akhir Sanggah UKT"
                    placeholder="Batas Akhir Sanggah UKT"
                    x-model="selected.disprove_payment_end_date"
                    required />
            </x-grid>
        </x-stack>
    </x-modal.form>

    <x-modal.form
        title="Edit Periode"
        model="editModal"
        x-on:submit.prevent="() => {
            $wire.save(selected)
            close()
        }">
        <x-stack class="w-full space-y-3">
            <x-select
                label="Jenis Periode"
                placeholder="Jenis Periode"
                :data="$options"
                x-model="selected.type"
                required />
            <template x-if="selected.type === 'Jalur Nasional'">
                <x-select
                    label="Jenis Periode Jalur Nasional"
                    placeholder="Jenis Periode Jalur Nasional"
                    x-model="selected.national_registration_reference"
                    :data="$nationalRegistrationPath"
                    required />
            </template>
            <template x-if="selected.type === 'Jalur Mandiri'">
                <x-grid class="w-full gap-y-4 md:gap-x-5 md:grid-cols-2">
                    <x-input.text
                        label="Gelombang"
                        placeholder="1, 2, 3, ...."
                        x-model="selected.wave"
                        required />
                    <x-input.date
                        label="Awal Registrasi"
                        placeholder="Awal Registrasi"
                        x-model="selected.registration_start_date"
                        required />
                    <x-input.date
                        label="Batas Akhir Registrasi"
                        placeholder="Batas Akhir Registrasi"
                        x-model="selected.registration_end_date"
                        required />
                    <x-input.date
                        label="Awal Pembayaran Uang Pendaftaran"
                        placeholder="Awal Pembayaran Uang Pendaftaran"
                        x-model="selected.exam_payment_start_date"
                        required />
                    <x-input.date
                        label="Batas Akhir Pembayaran Uang Pendaftaran"
                        placeholder="Batas Akhir Pembayaran Uang Pendaftaran"
                        x-model="selected.exam_payment_end_date"
                        required />
                </x-grid>
            </template>
            <x-grid class="w-full gap-y-4 md:gap-x-5 md:grid-cols-2">
                <x-input.date
                    label="Awal Registrasi Ulang"
                    placeholder="Awal Registrasi Ulang"
                    x-model="selected.document_submission_start_date"
                    required />
                <x-input.date
                    label="Batas Akhir Registrasi Ulang"
                    placeholder="Batas Akhir Registrasi Ulang"
                    x-model="selected.document_submission_end_date"
                    required />
                <x-input.date
                    label="Awal Pembayaran UKT"
                    placeholder="Awal Pembayaran UKT"
                    x-model="selected.tuition_payment_start_date"
                    required />
                <x-input.date
                    label="Batas Akhir Pembayaran UKT"
                    placeholder="Batas Akhir Pembayaran UKT"
                    x-model="selected.tuition_payment_end_date"
                    required />
                <x-input.date
                    label="Awal Sanggah UKT"
                    placeholder="Awal Sanggah UKT"
                    x-model="selected.disprove_payment_start_date"
                    required />
                <x-input.date
                    label="Batas Akhir Sanggah UKT"
                    placeholder="Batas Akhir Sanggah UKT"
                    x-model="selected.disprove_payment_end_date"
                    required />
            </x-grid>
        </x-stack>
    </x-modal.form>

    <x-modal.delete
        title="Hapus Periode"
        model="deleteModal"
        x-on:submit.prevent="() => {
            $wire.delete(selected.id)
            close()
        }" />

</x-user.admin>
