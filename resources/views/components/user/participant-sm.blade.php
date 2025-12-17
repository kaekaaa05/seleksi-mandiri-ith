<x-user-layout {{ $attributes }}>

    <x-slot name="sidebar">
        <x-sidebar.menu
            icon="ph ph-house"
            label="Beranda"
            routeName="participant.sm.home"
        >
        </x-sidebar.menu>
        @if((isset($user) && isset($user->classes->approved_study_program)) || $user->profile->approved_study_program_id != null)
            <x-sidebar.menu
                icon="ph ph-money"
                label="Pembayaran"
                routeName="participant.sm.payment"
            >
            </x-sidebar.menu>
        @endif
        @if($user->profile->isRegistrationWithCertificate())
            <x-sidebar.menu
                icon="ph ph-files"
                label="Sertifikat dan Wawancara"
                routeName="participant.sm.registration-docs"
            >
            </x-sidebar.menu>
        @endif
    </x-slot>

    @isset($header)
        <x-slot name="header">
            {{ $header }}
        </x-slot>
    @endisset

    @isset($styles)
        @push('styles')
            {{ $styles }}
        @endpush
    @endisset

    @isset($scripts)
        @push('scripts')
            {{ $scripts }}
        @endpush
    @endisset

    @isset($slot)
        {{ $slot }}
    @endisset

</x-user-layout>
