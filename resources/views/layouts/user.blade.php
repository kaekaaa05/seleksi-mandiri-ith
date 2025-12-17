<main class="h-full min-h-screen NPE-Body-root bg-surface-100">

    @php
        $userName = auth()->user()->name;
        $name = explode(' ', $userName);
        $blankPhoto =
            'https://ui-avatars.com/api/?name=' .
            $name[0] .
            '+' .
            end($name) .
            '&color=7F9CF5&background=EBF4FF';

        $userPhoto = $userPhoto ?? $blankPhoto;
    @endphp

    <x-stack
        class="w-full h-full justify-between hidden"
        id="root"
        x-data="{
            showSidebar: true,
            safeBattery: false,
            isMobile: window.innerWidth < 768 && window.innerHeight < 800,
            toggleSidebar() {
                this.showSidebar = !this.showSidebar
            },
            navigate(url) {
                $wire.switchView(url)
            },
        }"
        x-init="() => {
            showSidebar = localStorage.getItem('showSidebar') === 'true' ? true : false
        
            if (!localStorage.getItem('safeBattery') && isMobile)
                safeBattery = true
            else
                safeBattery = localStorage.getItem('safeBattery') === 'true' ? true : false
        
            if (window.innerWidth < 1024) {
                showSidebar = false
            }
        
            $watch('showSidebar', state => {
                localStorage.setItem('showSidebar', state)
            })
        }"
    >
        <aside class="fixed z-[5]">
            <section
                onclick="event.cancelBubble = true"
                class="fixed inset-0 z-[6] bg-base-100 border-r border-r-base-300 top-0 left-0 h-full min-h-screen duration-300 overflow-y-auto pb-10 scrollbar-hide"
                x-bind:class="[
                    showSidebar ? 'w-[calc(100%-3.5rem)] sm:w-[calc(100%-18rem)] lg:w-80' :
                    'w-0 md:w-28',
                    !safeBattery ? 'transition-all' :
                    'will-change-transform transition-transform',
                ]"
            >
                <x-stack class="gap-y-6 ">
                    <x-group
                        justify="center"
                        class="items-center w-full h-32 border-b cursor-pointer gap-x-2 border-b-base-300 flex-nowrap"
                        x-on:click="navigate('{{ route('common.homepage') }}')"
                    >
                        <img
                            src="{{ Reference::getLogo() }}"
                            width="70px"
                        />
                        <x-stack
                            class="mx-2 mt-2 text-center"
                            x-bind:class="!safeBattery ? 'transition-opacity delay-300' : ''"
                            x-show="showSidebar"
                            x-transition:enter="opacity-0 "
                            x-transition:enter-start="opacity-0 ease-in duration-350 delay-100"
                            x-transition:enter-end="opacity-100"
                        >
                            <span class="font-semibold text-black">Institut Teknologi</span>
                            <span class="text-2xl font-bold text-black">BJ Habibie</span>
                        </x-stack>
                    </x-group>

                    <x-stack class="items-end w-full space-y-3">
                        {{ $sidebar }}
                    </x-stack>
                </x-stack>
            </section>

            <x-overlay
                class="z-[4] fixed inset-0 bg-black-fix bg-opacity-50 backdrop-blur-[1px] transition-all"
                x-bind:class="showSidebar ? 'lg:hidden' : 'hidden'"
                x-on:click="toggleSidebar()"
            />

        </aside>

        <x-stack
            class="w-full h-full min-h-screen duration-200"
            x-bind:class="[
                showSidebar ? 'lg:pl-80 max-md:overflow-hidden' : 'md:pl-28',
                !safeBattery ? 'transition-all' : 'transition-transform lg:transition-all',
            ]"
        >

            <header
                class="NPE-Header-root w-full fixed top-0 lg:right-0 bg-base-100 border border-b-base-300 z-[5] h-16 duration-300"
                x-bind:class="[
                    showSidebar ?
                    'max-sm:ml-[calc(100%-3.5rem)] max-lg:ml-[calc(100%-18rem)] md:w-[calc(100%-20rem)]' :
                    'md:w-[calc(100%-7rem)]',
                    !safeBattery ?
                    'transition-all' :
                    'will-change-transform transition-transform',
                    isMobile ? 'h-14' : '',
                ]"
            >
                <x-group class="items-center justify-between h-full px-4 md:px-8 flex-nowrap">
                    <x-group>
                        <x-button
                            class="p-0 bg-transparent hover:bg-transparent text-primary md:hover:text-primary-200 w-fit"
                            x-on:click="toggleSidebar()"
                        >
                            <i
                                class="text-2xl md:text-4xl"
                                x-bind:class="window.innerWidth < 640 && showSidebar ?
                                    'ph ph-x' :
                                    'ph-bold ph-list'"
                            ></i>
                        </x-button>

                        <x-group
                            class="mx-3 transition-all"
                            x-bind:class="showSidebar ? 'max-md:hidden' : ''"
                        >
                            <x-group
                                class="mx-4 space-x-3 max-md:hidden"
                                x-bind:class="showSidebar ? 'max-lg:hidden' : ''"
                            >
                                @isset($header)
                                    {{ $header }}
                                @endisset
                            </x-group>

                            <x-group
                                class="space-x-2 text-sm font-bold cursor-pointer select-none md:hidden text-accent"
                                x-on:click="showSidebar = !showSidebar"
                            >
                                <span class="overflow-hidden truncate text-ellipsis">
                                    Admission ITH
                                </span>
                                <i class="text-lg ph-fill ph-student"></i>
                            </x-group>
                        </x-group>
                    </x-group>
                    
                    @if(Auth::user()->role == 'ADMIN' || Auth::user()->role == 'OP_RU' || Auth::user()->role == 'OP_SM' || Auth::user()->role == 'LEADER')
                        <x-year-selector />
                    @endif

                    <x-group
                        class="relative items-center justify-end space-x-2 md:w-1/5 flex-nowrap"
                        x-bind:class="showSidebar ? 'max-md:hidden' : ''"
                        x-data="{
                            showPopup: false,
                            darkMode: false,
                        }"
                        x-effect="$watch('darkMode', state => {
                                        document.documentElement.setAttribute('data-theme', state ? 'dark' : 'light')
                                        localStorage.setItem('theme', state ? 'dark' : 'light')
                                })"
                        x-init="() => {
                            if (!localStorage.getItem('theme')) {
                                darkMode = window.matchMedia('(prefers-color-scheme: dark)').matches ? true : false
                                document.documentElement.setAttribute('data-theme', darkMode ? 'dark' : 'light')
                            } else
                                darkMode = localStorage.getItem('theme') === 'dark' ? true : false
                        }"
                    >

                        <span
                            class="flex items-center h-8 w-8 md:w-10 md:h-10 rounded-full flex-shrink-0 select-none {{ isset($userPhoto) ? 'bg-base-100' : 'bg-accent' }}"
                        >
                            @isset($userPhoto)
                                <img
                                    class="object-cover w-8 h-8 rounded-full md:w-10 md:h-10"
                                    src="{{ $userPhoto }}"
                                />
                            @else
                                <i
                                    class="p-0 mx-auto text-2xl ph-bold ph-user text-primary md:text-3xl"></i>
                            @endisset
                        </span>
                        <span
                            class="overflow-hidden text-sm font-bold truncate text-ellipsis max-md:hidden"
                        >
                            {{ $userName }}
                        </span>

                        <x-button
                            class="p-0 bg-transparent hover:bg-transparent text-primary hover:text-primary w-fit"
                            x-on:click="showPopup = !showPopup"
                        >
                            <i class="text-xl font-bold ph ph-caret-down "></i>
                        </x-button>

                        <div
                            class="NPE-Navbar-Popup absolute top-0 right-0 md:-right-[1.4rem] mt-12 w-[12rem]"
                            x-show="showPopup"
                        >
                            <x-stack class="relative w-full h-full">
                                <i
                                    class="absolute right-0 p-0 text-2xl ph-fill ph-triangle text-surface-200 -top-4 md:right-5"
                                    style="-webkit-text-shadow: 0px -2px 0.4px rgb(255, 255, 255);
                                            -moz-text-shadow: 0px -2px 0.4px rgba(255, 255, 255, 255);
                                            text-shadow: 0px -2px 0.4px rgba(255, 255, 255, 255);"
                                ></i>

                                <x-stack
                                    class="w-full gap-2 px-3 py-2 border rounded-md shadow-lg bg-surface-200"
                                    x-on:click.away="showPopup = false"
                                >

                                    <x-stack class="w-full">
                                        <x-group
                                            class="justify-center mx-auto my-4 space-x-2"
                                            x-effect="$watch('safeBattery', state => {
                                                    localStorage.setItem('safeBattery', state)
                                                })"
                                        >
                                            <span>
                                                Hemat Daya:
                                            </span>
                                            <div
                                                class="relative w-12 h-6 transition duration-200 ease-linear rounded-full"
                                                x-bind:class="safeBattery ? 'bg-accent' : 'bg-gray-400'"
                                            >
                                                <label
                                                    for="toggle"
                                                    class="absolute left-0 w-6 h-6 mb-2 transition duration-100 ease-linear transform bg-white border-2 rounded-full cursor-pointer"
                                                    x-on:click="safeBattery = !safeBattery"
                                                    :class="[safeBattery ?
                                                        'translate-x-full border-primary' :
                                                        'translate-x-0 border-gray-400'
                                                    ]"
                                                >
                                                </label>
                                                <input
                                                    type="checkbox"
                                                    class="w-full h-full appearance-none active:outline-none focus:outline-none"
                                                    x-on:click="safeBattery = !safeBattery"
                                                />
                                            </div>
                                        </x-group>
                                        <x-group class="justify-center mx-auto my-4 space-x-2">
                                            <span>
                                                Mode Gelap:
                                            </span>
                                            <div
                                                class="relative w-12 h-6 transition duration-200 ease-linear rounded-full"
                                                x-bind:class="darkMode ? 'bg-accent' : 'bg-gray-400'"
                                            >
                                                <label
                                                    for="toggle"
                                                    class="absolute left-0 w-6 h-6 mb-2 transition duration-100 ease-linear transform bg-white border-2 rounded-full cursor-pointer"
                                                    x-on:click="darkMode = !darkMode"
                                                    :class="[darkMode ?
                                                        'translate-x-full border-primary' :
                                                        'translate-x-0 border-gray-400'
                                                    ]"
                                                >
                                                </label>
                                                <input
                                                    type="checkbox"
                                                    class="w-full h-full appearance-none active:outline-none focus:outline-none"
                                                    x-on:click="darkMode = !darkMode"
                                                />
                                            </div>
                                        </x-group>
                                    </x-stack>

                                    <x-divider class="w-full h-[1.5px] border-base-300" />

                                    <form
                                        class="w-full"
                                        action="{{ route('logout') }}"
                                        method="POST"
                                    >
                                        @csrf
                                        <x-button
                                            class="w-full bg-transparent border border-danger-200 hover:bg-danger-200 hover:text-white-fix text-danger-200"
                                            justify="start"
                                            type="submit"
                                        >
                                            <i class="text-lg ph-fill ph-sign-out"></i>
                                            <span class="flex-1 text-center">
                                                Logout
                                            </span>
                                        </x-button>
                                    </form>

                                </x-stack>
                            </x-stack>
                        </div>

                    </x-group>
                </x-group>
            </header>

            <x-stack
                id="NPE-Main-Content-Slot"
                class="w-full h-full min-h-full px-3 pt-20 pb-12 mx-auto max-w-7xl lg:pt-24 md:pb-14 md:mb-10 sm:px-6 md:px-8 lg:px-10 2xl:px-4"
                x-bind:class="isMobile ? 'pt-16' : ''"
                {{ $attributes->except(['title', 'class']) }}
            >
                {{ $slot }}
            </x-stack>

        </x-stack>

        <x-stack
            class="w-full align-bottom"
            x-bind:class="showSidebar ? 'lg:pl-80 max-md:overflow-hidden' : 'md:pl-28'"
        >
            <x-box class="w-full p-3 mx-auto text-center max-w-7xl bg-base-100 md:rounded-t-lg">
                <span class="text-sm italic text-base-300">
                    &copy; {{ date('Y') . ' ' . $campusName }}
                </span>
            </x-box>
        </x-stack>

    </x-stack>

    <x-preloader />

</main>
