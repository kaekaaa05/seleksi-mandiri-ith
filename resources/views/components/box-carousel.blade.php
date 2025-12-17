@php
    $length = $attributes->get('length', '0');
@endphp

{{-- TODO: Masih ada bug kecil (mungkin fitur), tombol previous malah kembali ke item awal wkwkw.  --}}

<x-box-wrapper
    x-data="{
        slideCount: {{ $length }},
        sliderWidth: window.innerWidth,
        activeIndex: 0,
        prev(e) {
            if (!(this.activeIndex > 0)) return
            e.scrollTo({
                left: e.clientWidth * (this.activeIndex - 1) * (this.sliderWidth < 1024 ? 1 : -1),
                behavior: 'smooth',
            });
        },
        next(e) {
            if (!(this.activeIndex < this.slideCount - 1)) return
            e.scrollTo({
                left: e.clientWidth * (this.activeIndex + 1),
                behavior: 'smooth',
            });
        },
        updateIndex(e) {
            this.activeIndex = Math.ceil(e.scrollLeft * (this.sliderWidth < 1024 ? 1 : 2) / e.clientWidth);
        },
    }"
    x-init="sliderWidth = window.innerWidth"
    x-on:resize.window="sliderWidth = window.innerWidth"
    x-bind:class="slideCount > 0 ? 'section-box relative' :
        'w-full md:px-5 lg:px-10 py-4 md:rounded-xl'"
>
    <x-flex
        class="w-full [&>*]:flex-shrink-0 overflow-x-auto scrollbar-hide gap-3 snap-x snap-mandatory px-5 md:px-0"
        x-bind:class="slideCount > 1 ? '[&>*]:md:w-[49.45%]' : '[&>*]:flex-1'"
        x-on:scroll="updateIndex($event.target)"
        x-ref="slider"
        grow
    >
        {{ $slot }}
    </x-flex>

    <x-box class="w-full h-full absolute inset-0 overflow-visible pointer-events-none">
        <x-group
            class="w-full h-full justify-between max-md:px-3 max-md:[&>button]:border max-md:[&>button]:border-primary"
        >
            <x-button
                class="rounded-full bg-secondary-100 text-primary p-2 flex-shrink-0 hover:bg-primary hover:text-accent h-auto pointer-events-auto"
                x-bind:class="showSidebar ? 'md:-ml-2' : 'md:-ml-5'"
                x-bind:disabled="activeIndex === 0"
                x-on:click="prev($refs.slider)"
            >
                <i class="ph ph-caret-left text-2xl"></i>
            </x-button>
            <x-button
                class="rounded-full bg-secondary-100 text-primary p-2 flex-shrink-0 hover:bg-primary hover:text-accent h-auto pointer-events-auto"
                x-bind:disabled="activeIndex === slideCount - 1"
                x-bind:class="showSidebar ? 'md:-mr-2' : 'md:-mr-5'"
                x-on:click="next($refs.slider)"
            >
                <i class="ph ph-caret-right text-2xl"></i>
            </x-button>
        </x-group>

    </x-box>

</x-box-wrapper>
