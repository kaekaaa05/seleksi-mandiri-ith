<x-user.leader x-data="{
    selected: {
        id: null,
        name: null,
        email: null,
        role: null,
    },
    createModal: false,
    editModal: false,
    removeModal: false,
    create() {
        this.createModal = true;
    },
    edit(id, name, email, role) {
        this.selected.id = text(id);
        this.selected.name = text(name);
        this.selected.email = text(email);
        this.selected.role = text(role);
        this.editModal = true;
    },
    remove(id, name) {
        this.selected.id = text(id);
        this.selected.name = text(name);
        this.removeModal = true;
    },
}">
    <x-stack class="w-full space-y-2 md:space-y-3">

        <x-box-wrapper class="px-3 sm:px-5 md:px-12 py-6 md:py-8 w-full md:rounded-xl">
            <h1 class="font-bold text-3xl text-primary">
                Operator
            </h1>
        </x-box-wrapper>

        <x-box-wrapper class="px-3 sm:px-5 md:px-12 py-6 md:py-8 w-full md:rounded-xl">

            <x-stack class="w-full space-y-3">
                <x-group
                    class="w-full max-md:space-y-2 max-md:[&>*]:w-full min-h-12"
                    justify="between"
                >
                    <h1 class="font-bold text-2xl text-primary">
                        Daftar Operator
                    </h1>
                    <x-button
                        class="bg-transparent hover:bg-primary-100 text-primary border border-primary hover:text-white-fix space-x-3 px-3 rounded-lg"
                        x-on:click="create()"
                    >
                        <span>Tambah User</span>
                        <i class="ph-bold ph-plus text-lg "></i>
                    </x-button>
                </x-group>

                <livewire:tables.leader.masterdata.operator :key="$table_operator" />

            </x-stack>

        </x-box-wrapper>

    </x-stack>

    {{-- Modal Tambah User --}}
    <x-modal.form
        title="Tambah User"
        submitLabel="Tambah"
        model="createModal"
        x-data="{
            name: null,
            email: null,
            role: null,
            password: null,
            confirmPassword: null,
        }"
        x-on:submit.prevent="() => {
            $wire.createUser(name, email, role, password, confirmPassword)
            close()
        }"
    >
        <x-input.text
            label="Nama"
            placeholder="Nama"
            required
            x-model="name"
        />
        <x-input.text
            label="Email"
            placeholder="Email"
            required
            x-model="email"
        />

        <x-select
            label="Role"
            placeholder="Pilih Role"
            required
            :data="$roles"
            x-model="role"
        />
        <x-input.password
            label="Password"
            placeholder="Password"
            required
            x-model="password"
        />
        <x-input.password
            label="Konfirmasi Password"
            placeholder="Konfirmasi Password"
            required
            x-model="confirmPassword"
        />
    </x-modal.form>

    {{-- Modal Edit User --}}
    <x-modal.form
        title="Edit User"
        submitLabel="Edit"
        model="editModal"
        x-data="{
            editingPassword: false,
            name: selected.name,
            email: selected.email,
            role: selected.role,
            password: null,
            confirmPassword: null,
        }"
        x-on:submit.prevent="() => {
            $wire.editUser(selected.id, name, email, role, password, confirmPassword);
            close()
        }"
    >
        <x-input.text
            label="Nama"
            placeholder="Nama"
            required
            x-model="name"
        />
        <x-input.text
            label="Email"
            placeholder="Email"
            required
            x-model="email"
        />
        <x-select
            label="Role"
            placeholder="Pilih Role"
            required
            :data="$roles"
            x-model="role"
        />

        <span
            class="text-accent font-bold cursor-pointer hover:text-accent-300"
            x-on:click="editingPassword = true"
            x-show="!editingPassword"
        >
            Ubah Password
        </span>

        <template x-if="editingPassword">

            <x-stack class="w-full space-y-3">

                <x-input.password
                    label="Password"
                    placeholder="Password"
                    required
                    x-model="password"
                />

                <x-input.password
                    label="Konfirmasi Password"
                    placeholder="Konfirmasi Password"
                    required
                    x-model="confirmPassword"
                />

                <span
                    class="text-danger-100 font-bold cursor-pointer hover:text-danger-300"
                    x-on:click="editingPassword = false"
                >
                    Batal Mengubah Password
                </span>

            </x-stack>

        </template>

    </x-modal.form>

    {{-- Modal Hapus User --}}
    <x-modal.delete
        model="removeModal"
        title="Hapus User?"
        x-on:submit.prevent="() => {
            $wire.removeUser(selected.id, selected.name); 
            close()
        }"
    />

</x-user.leader>
