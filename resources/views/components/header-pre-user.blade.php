@props([])

<header class="top-0 w-full transition-colors duration-300 border bg-base-100 border-b-black/40">
    <x-group class="items-center justify-between px-2 py-3 text-black md:px-10">
        <div class="flex gap-5 font-medium">
            <img
                src="{{ Reference::getLogo() }}"
                class="w-12 h-12 md:w-16 md:h-16"
            />
            <x-stack class="mt-1 font-bold text-md max-md:text-sm">
                <span class="mx-auto text-3xl text-primary max-md:text-xl">Admission</span>
                <span class="text-orange-100">Institut Teknologi BJ Habibie</span>
            </x-stack>
        </div>
    </x-group>
</header>
