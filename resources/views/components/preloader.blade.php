<div
    {{ $attributes->class(['flex flex-col fixed w-screen h-screen justify-center items-center text-primary md:text-lg']) }}
    x-data="{
        preload(element) {
            document.getElementById('root').classList.remove('hidden')
            element.remove()
        }
    }"
    x-init="preload($el)"
    wire:key='preloader-{{ str()->random(5) }}'
>
    <span class="animate-spin font-bold text-xl">i</span>
    <span class="animate-bounce">Memuat...</span>
</div>
