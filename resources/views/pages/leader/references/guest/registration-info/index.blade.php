<x-user.leader x-data="{
    modalType: '',
    addModal: false,
    editModal: false,
    deleteModal: false,
    selectedData: [],
    data: {
        title: '',
        starting_date: '',
        ending_date: '',
        type: '',
        description: '',
    },
    toggleCreate(modalType) {
        this.data.type = modalType;
        this.modalType = modalType;
        this.addModal = !this.addModal;
    },
    toggleEdit(modalType, data) {
        this.selectedData = data;
        this.modalType = modalType;
        this.editModal = !this.editModal;
    },
    toggleDelete(modalType, data) {
        this.selectedData = data;
        this.modalType = modalType;
        this.deleteModal = !this.deleteModal;
    },
    {{-- selectedData: {{json_encode($selectedData)}} --}}
}">

    <x-slot name="header">
        <x-group class="space-x-2 [&>*]:select-none">
            <a
                class="hover:text-primary"
                href="{{ route('leader.references.guest') }}"
                wire:navigate
            >
                Referensi Guest
            </a>
            <span>
                /
            </span>
            <span class="font-bold text-accent">
                Kelola Informasi Pendaftaran
            </span>
        </x-group>
    </x-slot>

    <x-stack class="panel-root">
        <x-box-wrapper class="section-box">
            <x-group class="gap-3">
                <x-button
                    class="gap-2 px-2 bg-transparent rounded-lg text-primary hover:text-white-fix hover:bg-primary"
                    x-on:click="navigate('{{ route('leader.references.guest') }}')"
                >
                    <i class="text-2xl ph ph-arrow-left md:text-3xl"></i>
                </x-button>
                <x-text class="text-2xl font-bold text-primary md:text-3xl">
                    Kelola Informasi Pendaftaran
                </x-text>
            </x-group>
        </x-box-wrapper>

        {{-- Jalur Nasional --}}
        <x-box-wrapper
            class="section-box"
            x-data="{
                jalurNasional: 'SNBP',
                viewJalur: function(value) {
                    this.jalurNasional = value;
                },
            }"
        >

            <x-stack class="w-full space-y-4">

                <h1 class="text-2xl font-bold md:text-3xl">
                    Jalur Nasional
                </h1>

                <x-group class="pb-6 gap-3 md:gap-4 [&>button]:h-11 [&>button]:px-8 max-md:pb-8">
                    <button
                        class="font-bold rounded-lg md:rounded-xl text-surface-300"
                        x-on:click="viewJalur('SNBP')"
                        x-bind:disabled="jalurNasional === 'SNBP'"
                        x-bind:class="jalurNasional === 'SNBP' ?
                            'bg-primary text-white hover:cursor-not-allowed' :
                            'bg-transparent border border-surface-300 hover:bg-primary-200 hover:text-accent-100 hover:border-0'"
                    >
                        SNBP
                    </button>
                    <button
                        class="font-bold rounded-lg md:rounded-xl text-surface-300"
                        x-on:click="viewJalur('SNBT')"
                        x-bind:disabled="jalurNasional === 'SNBT'"
                        x-bind:class="jalurNasional === 'SNBT' ?
                            'bg-primary text-white hover:cursor-not-allowed' :
                            'bg-transparent border border-surface-300 hover:bg-primary-200 hover:text-accent-100 hover:border-0'"
                    >
                        SNBT
                    </button>
                </x-group>

            </x-stack>

            <x-stack
                x-show="jalurNasional === 'SNBP'"
                class="w-full space-y-8"
            >
                @foreach ($jalurNasional_SNBP as $item)
                    <x-group class="items-center w-full gap-2 md:gap-12">

                        <span class="text-2xl font-bold text-primary md:w-1/4">
                            {{ $item['period'] }}
                        </span>
                        <x-stack class="md:flex-1">
                            <span class="text-xl font-bold">
                                {{ $item['title'] }}
                            </span>
                            <span>
                                {{ $item['description'] }}
                            </span>
                        </x-stack>
                        <x-group
                            class="justify-end w-full gap-4 px-3 text-xl rounded-lg max-md:border md:w-fit md:gap-2 max-md:py-2"
                        >
                            <x-table.edit
                                x-on:click="toggleEdit('SNBP', {{ json_encode($item) }})" />
                            <x-table.delete
                                x-on:click="toggleDelete('SNBP',{{ json_encode($item) }})"
                            />
                        </x-group>
                    </x-group>
                @endforeach

                <x-button
                    class="w-full h-10 my-4 bg-surface-200 text-black/60 hover:bg-black-fix/60 hover:text-white-fix"
                    x-on:click="toggleCreate('SNBP')"
                >
                    <i class="text-2xl ph ph-plus"></i></i>
                </x-button>

            </x-stack>

            <x-stack
                x-show="jalurNasional === 'SNBT'"
                class="w-full space-y-8"
            >
                @foreach ($jalurNasional_SNBT as $item)
                    <x-group class="items-center w-full gap-2 md:gap-12">

                        <span class="text-2xl font-bold text-primary md:w-1/4">
                            {{ $item['period'] }}
                        </span>
                        <x-stack class="md:flex-1">
                            <span class="text-xl font-bold">
                                {{ $item['title'] }}
                            </span>
                            <span>
                                {{ $item['description'] }}
                            </span>
                        </x-stack>
                        <x-group
                            class="justify-end w-full gap-4 px-3 text-xl rounded-lg max-md:border md:w-fit md:gap-2 max-md:py-2"
                        >
                            <x-table.edit
                                x-on:click="toggleEdit('SNBT', {{ json_encode($item) }})" />
                            <x-table.delete
                                x-on:click="toggleDelete('SNBT',{{ json_encode($item) }})"
                            />
                        </x-group>
                    </x-group>
                @endforeach

                <x-button
                    class="w-full h-10 my-4 bg-surface-200 text-black/60 hover:bg-black-fix/60 hover:text-white-fix"
                    x-on:click="toggleCreate('SNBT')"
                >
                    <i class="text-2xl ph ph-plus"></i></i>
                </x-button>

            </x-stack>

        </x-box-wrapper>

        <x-box-wrapper
            class="section-box"
            x-data="{
                jalurMandiri: 'SM-UTBK',
                viewJalur: function(value) {
                    this.jalurMandiri = value;
                },
            }"
        >

            <x-stack class="w-full space-y-4">

                <h1 class="text-2xl font-bold md:text-3xl">
                    Jalur Mandiri
                </h1>

                <x-group class="pb-6 gap-3 md:gap-4 [&>button]:h-11 [&>button]:px-8 max-md:pb-8">
                    <button
                        class="font-bold rounded-lg md:rounded-xl text-surface-300"
                        x-on:click="viewJalur('SM-UTBK')"
                        x-bind:disabled="jalurMandiri === 'SM-UTBK'"
                        x-bind:class="jalurMandiri === 'SM-UTBK' ?
                            'bg-primary text-white hover:cursor-not-allowed' :
                            'bg-transparent border border-surface-300 hover:bg-primary-200 hover:text-accent-100 hover:border-0'"
                    >
                        SM-UTBK
                    </button>
                    <button
                        class="font-bold rounded-lg md:rounded-xl text-surface-300"
                        x-on:click="viewJalur('SM-PSB')"
                        x-bind:disabled="jalurMandiri === 'SM-PSB'"
                        x-bind:class="jalurMandiri === 'SM-PSB' ?
                            'bg-primary text-white hover:cursor-not-allowed' :
                            'bg-transparent border border-surface-300 hover:bg-primary-200 hover:text-accent-100 hover:border-0'"
                    >
                        SM-PSB
                    </button>
                </x-group>

            </x-stack>

            <x-stack
                class="w-full space-y-8"
                x-show="jalurMandiri === 'SM-UTBK'"
            >
                @foreach ($jalurMandiri_UTBK as $item)
                    <x-group class="items-center w-full gap-2 md:gap-12">
                        <span class="text-2xl font-bold text-primary md:w-1/4">
                            {{ $item['period'] }}
                        </span>
                        <x-stack class="md:flex-1">
                            <span class="text-xl font-bold">
                                {{ $item['title'] }}
                            </span>
                            <span>
                                {{ $item['description'] }}
                            </span>
                        </x-stack>
                        <x-group
                            class="justify-end w-full gap-4 px-3 text-xl rounded-lg max-md:border md:w-fit md:gap-2 max-md:py-2"
                        >
                            <x-table.edit
                                x-on:click="toggleEdit('SM-UTBK', {{ json_encode($item) }})"
                            />
                            <x-table.delete
                                x-on:click="toggleDelete('SM-UTBK',{{ json_encode($item) }})"
                            />
                        </x-group>
                    </x-group>
                @endforeach

                <x-button
                    class="w-full h-10 my-4 bg-surface-200 text-black/60 hover:bg-black-fix/60 hover:text-white-fix"
                    x-on:click="toggleCreate('SM-UTBK')"
                >
                    <i class="text-2xl ph ph-plus"></i></i>
                </x-button>

            </x-stack>

            <x-stack
                class="w-full space-y-8"
                x-show="jalurMandiri === 'SM-PSB'"
            >
                @foreach ($jalurMandiri_PSB as $item)
                    <x-group class="items-center w-full gap-2 md:gap-12">

                        <span class="text-2xl font-bold text-primary md:w-1/4">
                            {{ $item['period'] }}
                        </span>
                        <x-stack class="md:flex-1">
                            <span class="text-xl font-bold">
                                {{ $item['title'] }}
                            </span>
                            <span>
                                {{ $item['description'] }}
                            </span>
                        </x-stack>
                        <x-group
                            class="justify-end w-full gap-4 px-3 text-xl rounded-lg max-md:border md:w-fit md:gap-2 max-md:py-2"
                        >
                            <x-table.edit
                                x-on:click="toggleEdit('SM-PSB', {{ json_encode($item) }})"
                            />
                            <x-table.delete
                                x-on:click="toggleDelete('SM-PSB',{{ json_encode($item) }})"
                            />
                        </x-group>
                    </x-group>
                @endforeach

                <x-button
                    class="w-full h-10 my-4 bg-surface-200 text-black/60 hover:bg-black-fix/60 hover:text-white-fix"
                    x-on:click="toggleCreate('SM-PSB')"
                >
                    <i class="text-2xl ph ph-plus"></i></i>
                </x-button>

            </x-stack>

        </x-box-wrapper>

    </x-stack>

    <x-modal.form
        title="Tambah Periode Pendaftaran"
        model="addModal"
        x-on:submit.prevent="() => {
            $wire.save(modalType, data);
            close();
        }"
    >
        <x-stack class="w-full space-y-3 md:space-y-5">
            <x-group
                class="w-full justify-between items-start [&>*]:md:flex-1 [&>*]:max-md:w-full gap-3 md:gap-5"
            >
                <x-input.date
                    label="Tanggal Mulai"
                    placeholder="Tanggal Mulai"
                    required
                    x-model="data.starting_date"
                />

                <x-stack
                    class="w-full gap-2"
                    x-data="{
                        disabled: true,
                    }"
                >
                    <x-input.date
                        label="Tanggal Selesai"
                        placeholder="Tanggal Selesai"
                        x-bind:disabled="disabled"
                        x-model="data.ending_date"
                    />
                    <x-input.checkbox
                        label="Dengan Tanggal Berakhir"
                        x-on:click="disabled = !disabled"
                    />
                </x-stack>
            </x-group>

            <x-input.text
                label="Judul Periode Pendafataran"
                placeholder="Judul Periode Pendafataran"
                required
                x-model="data.title"
            />

            <x-select
                label="Jenis Periode Pendafataran"
                placeholder="Jenis Periode Pendafataran"
                required
                x-model="data.type"
                :data='$type_options'
            />

            <x-input.textarea
                label="Deskripsi Periode Pendafataran"
                placeholder="Deskripsi Periode Pendafataran"
                required
                x-model="data.description"
            />

        </x-stack>

    </x-modal.form>

    <x-modal.form
        title="Edit Periode Pendaftaran"
        model="editModal"
        x-on:submit.prevent="() => {
            $wire.update(modalType, selectedData);
            close();
        }"
    >
        <x-stack class="w-full space-y-3 md:space-y-5">
            <x-group
                class="w-full justify-between items-start [&>*]:md:flex-1 [&>*]:max-md:w-full gap-3 md:gap-5"
            >
                <x-input.date
                    label="Tanggal Mulai"
                    placeholder="Tanggal Mulai"
                    required
                    x-model="selectedData.start_date_formatted"
                />

                <x-stack
                    class="w-full gap-2"
                    x-data="{
                        disabled: true,
                    }"
                >
                    <x-input.date
                        label="Tanggal Selesai"
                        placeholder="Tanggal Selesai"
                        x-bind:disabled="disabled"
                        x-model="selectedData.end_date_formatted"
                    />
                    <x-input.checkbox
                        label="Dengan Tanggal Berakhir"
                        x-on:click="disabled = !disabled"
                    />
                </x-stack>
            </x-group>

            <x-input.text
                label="Judul Periode Pendafataran"
                placeholder="Judul Periode Pendafataran"
                required
                x-model="selectedData.title"
            />

            <x-select
                label="Jenis Periode Pendafataran"
                placeholder="Jenis Periode Pendafataran"
                required
                x-model="selectedData.type"
                :data='$type_options'
            />

            <x-input.textarea
                label="Deskripsi Periode Pendafataran"
                placeholder="Deskripsi Periode Pendafataran"
                x-model="selectedData.description"
            />

        </x-stack>

    </x-modal.form>

    <x-modal.delete
        title="Hapus Periode Pendaftaran"
        model="deleteModal"
        x-on:submit.prevent="() => {
            $wire.delete(selectedData);
            close();
        }"
    />



</x-user.admin>
