<x-guest-layout no-header>
    <div class="flex items-center justify-center w-full min-h-screen bg-surface-200">
        <div class="container flex-1 w-full min-h-full max-h-7xl md:h-screen md:py-12 max-w-screen md:px-5">

            <x-box-wrapper class="h-screen p-3 mx-auto md:h-full md:w-full md:rounded-xl max-md:pb-12 max-w-7xl md:p-5">

                <form
                    action="{{ route('login.post') }}"
                    method="POST"
                    class="w-full h-full"
                >
                    @csrf

                    <x-group class="items-start justify-between w-full h-0 min-h-full">

                        {{-- SISI KIRI: FORM LOGIN --}}
                        <x-stack class="h-full max-lg:w-full min-[2160px]:w-full relative justify-center flex-1 overflow-y-auto scrollbar-hide">

                            <a href="{{ Route::has('common.homepage') ? route('common.homepage') : url('/') }}">
                                <x-button type="button" class="absolute top-0 h-auto p-1 bg-transparent border rounded-full md:m-6 border-primary md:p-2 hover:bg-primary group">
                                    <i class="text-3xl ph-light ph-arrow-left md:text-4xl text-primary group-hover:text-white-fix"></i>
                                </x-button>
                            </a>

                            <x-stack class="w-full h-full md:py-24 md:px-24 gap-y-4">

                                <x-stack class="text-3xl font-semibold max-md:ms-auto md:text-5xl text-primary">
                                    <span class="max-md:ms-auto">Login</span>
                                    <span class="text-sm md:hidden">Institut Teknologi B.J. Habibie</span>
                                </x-stack>

                                <x-page-label text="Silahkan login menggunakan Email (SNBP) atau Nomor Peserta / NISN." />

                                {{-- Menampilkan Error Jika Login Gagal --}}
                                @if ($errors->has('login'))
                                    <div class="p-3 text-sm text-white bg-red-500 rounded-lg">
                                        {{ $errors->first('login') }}
                                    </div>
                                @endif

                                <x-stack class="w-full gap-y-6">

                                    {{-- PERBAIKAN: Menambahkan attribute NAME agar terbaca Controller --}}
                                    <x-input.text
                                        label="Email/Nomor Peserta"
                                        placeholder="Email/NISN"
                                        name="login"
                                        value="{{ old('login') }}"
                                        required
                                        autocomplete="username"
                                    >
                                        <i class="ph ph-at"></i>
                                    </x-input.text>

                                    <x-input.password
                                        label="Password"
                                        placeholder="Password"
                                        name="password"
                                        required
                                        autocomplete="current-password"
                                    />

                                    <x-input.checkbox
                                        label="Ingat Saya"
                                        name="remember"
                                    />

                                    <x-group class="items-center pb-12 gap-x-8">
                                        <x-button
                                            class="gap-3 px-8 rounded-lg hover:bg-primary/60"
                                            type="submit"
                                        >
                                            <x-text>Login</x-text>
                                        </x-button>

                                        <a href="{{ Route::has('login-sso') ? route('login-sso') : '#' }}"
                                           class="text-gray-400 hover:text-primary">
                                            Login Using SSO
                                        </a>
                                    </x-group>
                                </x-stack>
                            </x-stack>
                        </x-stack>

                        {{-- SISI KANAN: GAMBAR GEDUNG --}}
                        <x-stack class="h-full w-2/5 relative max-lg:hidden min-[2160px]:hidden rounded-md bg-gradient-to-t from-primary/50 to-primary/20 overflow-hidden">
                            <img
                                src="{{ asset('images/kampus1.jpeg') }}"
                                class="absolute inset-0 object-cover w-full h-full opacity-60"
                                onerror="this.src='https://placehold.co/600x800?text=Foto+Gedung+ITH'"
                            >
                            <div class="absolute inset-0 bg-primary/30"></div>
                            <x-stack class="absolute bottom-0 px-8 pb-8 gap-y-8">
                                <img src="{{ asset('images/logo-ith.png') }}" width="130px" class="relative z-10" />
                                <x-stack class="w-full font-semibold text-white-fix lg:text-3xl relative z-10">
                                    <span>Institut Teknologi</span>
                                    <span>Bacharuddin Jusuf Habibie</span>
                                </x-stack>
                            </x-stack>
                        </x-stack>

                    </x-group>
                </form>
            </x-box-wrapper>
        </div>
    </div>
</x-guest-layout>
