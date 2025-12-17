<x-user.participant-sm x-data="{ opened: false }">

    <x-stack class="w-full h-0 min-h-full grow">

        <x-group
            class="w-full"
            justify="between"
        >
            <x-page-title text="Pembayaran UKT" />
            <x-page-label
                class="w-fit text-black/70 bg-danger-100"
                text="Tidak Lulus"
            />
        </x-group>

        <x-stack class="w-full bg-black h-0 min-h-full my-24 gap-y-7">

            <img
                src="{{ asset('images/rejected.svg') }}"
                class="w-1/2 mx-auto"
            >
            <x-stack class="w-full items-center text-base-300">
                <span>Maaf, kamu tidak dapat mengakses halaman ini,</span>
                <span>kamu tidak Lulus Seleksi Mandiri</span>
            </x-stack>
        </x-stack>

    </x-stack>

</x-user.participant-sm>
