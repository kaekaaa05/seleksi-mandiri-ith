<x-user.leader>
    <x-stack class="panel-root">
        <x-box-wrapper class="section-box">
            <x-text class="text-2xl font-bold text-primary md:text-3xl">
                Referensi Guest
            </x-text>
        </x-box-wrapper>

        <x-grid class="w-full gap-3 py-2 sm:grid-cols-2 lg:grid-cols-3 md:gap-4 md:py-0">
            @foreach ($menu as $item)
                <x-box-wrapper
                    class="cursor-pointer section-box hover:bg-base-200/20 group lg:h-54"
                    x-on:click="navigate('{{ route($item['route']) }}')"
                >
                    <x-stack class="justify-between w-full h-full space-y-2 ">
                        <i class="ph {{ $item['icon'] }} text-accent text-4xl md:text-6xl"></i>
                        <x-group class="w-full font-bold">
                            <x-text class="flex-1 text-2xl text-primary">
                                {{ $item['title'] }}
                            </x-text>
                            <i
                                class="text-2xl transition-transform duration-150 ph ph-caret-right text-accent md:text-3xl group-hover:transform group-hover:translate-x-3">
                            </i>
                        </x-group>
                    </x-stack>
                </x-box-wrapper>
            @endforeach
        </x-grid>
    </x-stack>
</x-user.leader>
