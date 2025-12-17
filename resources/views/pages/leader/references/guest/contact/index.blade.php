<x-user.leader x-data="{
    editModal: false,
    toggleEdit() {
        this.editModal = !this.editModal;
    },
    data: {
        address: '{{ $campusContact['address'] }}',
        email: '{{ $campusContact['email'] }}',
        phone: '{{ $campusContact['phone'] }}',
        instagram: '{{ $campusContact['instagram'] }}',
    }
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
                Kelola Kontak
            </span>
        </x-group>
    </x-slot>

    <x-stack class="panel-root">
        <x-box-wrapper class="section-box">
            <x-group class="justify-between w-full md:gap-3">
                <x-group class="gap-3">
                    <x-button
                        class="gap-2 px-2 bg-transparent rounded-lg text-primary hover:text-white-fix hover:bg-primary"
                        x-on:click="navigate('{{ route('leader.references.guest') }}')"
                    >
                        <i class="text-2xl ph ph-arrow-left md:text-3xl"></i>
                    </x-button>
                    <x-text class="text-2xl font-bold text-primary md:text-3xl">
                        Kelola Kontak
                    </x-text>
                </x-group>

                <x-button
                    class="button-outline-warning"
                    x-on:click="toggleEdit()"
                >
                    <span class="hidden md:inline">
                        Edit Kontak
                    </span>
                    <i class="text-2xl ph ph-pencil"></i>
                </x-button>
            </x-group>
        </x-box-wrapper>

        <x-box-wrapper class="relative section-box bg-primary">
            <x-image
                src="{{ Reference::vector('information_people.svg') }}"
                class="absolute z-[0] bottom-0 left-0 md:left-1/3 md:w-1/3"
            />
            <x-stack class="w-full space-y-12 text-white-fix">
                <x-group class="space-x-4 text-lg md:text-2xl">
                    <i class="text-5xl ph ph-map-pin"></i>
                    <x-group class="flex-1">
                        <p x-text="data.address"></p>
                    </x-group>
                </x-group>

                <x-group class="space-x-4 text-lg md:text-2xl">
                    <i class="text-5xl ph ph-whatsapp-logo"></i>
                    <x-group class="flex-1">
                        <p x-text="data.phone"></p>
                    </x-group>
                </x-group>

                <x-group class="space-x-4 text-lg md:text-2xl">
                    <i class="text-5xl ph ph-envelope"></i>
                    <x-group class="flex-1">
                        <p x-text="data.email"></p>
                    </x-group>
                </x-group>

                <x-group class="space-x-4 text-lg md:text-2xl">
                    <i class="text-5xl ph ph-instagram-logo"></i>
                    <x-group class="flex-1">
                        <p x-text="data.instagram"></p>
                    </x-group>
                </x-group>
            </x-stack>
        </x-box-wrapper>
    </x-stack>

    <x-modal.form
        model="editModal"
        title="Edit Informasi Kontak"
        x-on:submit.prevent="() => {
            $wire.update(data);
            close()
        }"
    >
        <x-input.text
            label="Alamat"
            placeholder="Alamat"
            required
            x-model="data.address"
        />
        <x-input.text
            label="Email"
            placeholder="Email"
            required
            x-model="data.email"
        />
        <x-input.text
            label="Whatsapp"
            placeholder="Whatsapp"
            required
            x-model="data.phone"
        />
        <x-input.text
            label="Instagram"
            placeholder="Instagram"
            required
            x-model="data.instagram"
        />
    </x-modal.form>
</x-user.leader>
