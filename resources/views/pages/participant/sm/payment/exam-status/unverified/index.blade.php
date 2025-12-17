<x-user.participant-sm x-data="{ opened: false }">

    <x-stack class="w-full h-0 min-h-full grow">

        <x-group
            class="w-full"
            justify="between"
        >
            <x-page-title text="Pembayaran UKT" />
            <x-page-label
                class="w-fit"
                text="Belum Ujian"
            />
        </x-group>

        <x-stack class="w-full bg-black h-0 min-h-full my-24 gap-y-7">

            <img
                src="{{ asset('images/not-available.svg') }}"
                class="w-1/2 mx-auto"
            >
            <x-stack class="w-full items-center text-base-300">
                <span>Kamu baru dapat mengakses halaman ini</span>
                <span>jika telah Lulus Ujian Seleksi Mandiri</span>
            </x-stack>
        </x-stack>

    </x-stack>

</x-user.participant-sm>
