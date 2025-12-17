<x-user.operator-sm>
    <x-stack class="w-full space-y-2 md:space-y-3">

        <x-box-wrapper class="px-3 sm:px-5 md:px-12 py-6 md:py-8 w-full md:rounded-xl">
            <h1 class="font-bold text-3xl text-primary">
                Kelola Mahasiswa
            </h1>
        </x-box-wrapper>

        <x-box-wrapper class="px-3 sm:px-5 md:px-12 py-6 md:py-8 w-full md:rounded-xl">

            <x-stack class="w-full space-y-3">
                <x-group
                    class="w-full max-md:space-y-2 max-md:[&>*]:w-full min-h-12"
                    justify="between"
                >
                    <h1 class="font-bold text-2xl text-primary">
                        Daftar Mahasiswa
                    </h1>
                </x-group>

                <livewire:tables.shared.student-list
                    :key="$table_student_list"
                    studentType="SM"
                />
            </x-stack>

        </x-box-wrapper>

    </x-stack>

</x-user.operator-sm>
