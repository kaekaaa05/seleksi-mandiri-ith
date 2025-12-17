<x-stack
    x-data="{
        messages: [],
        type: 'success',
        remove(mid) {
            $dispatch('close-notify', { id: mid })
            let eventMessage = this.messages.filter((item) => {
                return item.id == mid
            })
            if (eventMessage.length) {
                setTimeout(() => {
                    this.messages.splice(this.messages.indexOf(m[0]), 1)
                }, 2000)
            }
        },
    }"
    x-on:notify.window="() => {
        let mid = Date.now(); 
        type = $event.detail.type;
        messages.push({
            id: mid, 
            msg: $event.detail.message
        }); 

        setTimeout(() => { 
            remove(mid) 
        }, 3000)
    }"
    class="lg:mt-14 z-[9999] fixed inset-0 items-end justify-end px-4 py-6 pointer-events-none sm:p-6 sm:justify-start space-y-4"
>
    <template
        x-for="(message, messageIndex) in messages"
        :key="messageIndex"
        hidden
    >
        <x-box
            x-data="{ id: message.id, show: false }"
            x-init="$nextTick(() => { show = true })"
            class="will-transform transition-transform transform"
            x-show="show"
            x-on:close-notify.window="if ($event.detail.id == id) {show=false}"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="translate-y-8 opacity-0 sm:translate-y-0 sm:translate-x-6"
            x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
            x-transition:leave="ease-in duration-300"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0 sm:translate-y-0 sm:translate-x-6"
            class="max-w-sm w-full bg-white pointer-events-auto rounded-lg shadow-lg"
        >
            <x-box class="overflow-hidden">
                <x-group class="px-5 py-2 gap-3">
                    <x-box class="flex-shrink-0 pt-1">
                        <i
                            class="ph text-3xl"
                            x-bind:class="{
                                'text-success ph-check-circle': type === 'success',
                                'text-danger ph-x-circle': type === 'error',
                                'text-warning ph-warning-circle': type === 'warning',
                                'text-info ph-info': type === 'info',
                            }"
                        ></i>
                    </x-box>
                    <x-text
                        x-text="message.msg"
                        class="flex-1 text-sm leading-5 font-medium text-black/80"
                    />
                    <button
                        x-on:click="remove(message.id)"
                        class="inline-flex text-gray-400 focus:outline-none focus:text-gray-500 transition ease-in-out duration-150"
                    >
                        <i class="ph ph-x"></i>
                    </button>
                </x-group>
            </x-box>
        </x-box>
    </template>
</x-stack>
