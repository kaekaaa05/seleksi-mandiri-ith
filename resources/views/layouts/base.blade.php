@props([
    'description' => '',
    'keywords' => '',
    'title' => null,
])

<!DOCTYPE html>
<html
    lang="{{ str_replace('_', '-', app()->getLocale()) }}"
    translate="no"
>

<head>
    @isset($title)
        <title>{{ $title }} - Admission ITH</title>
    @else
        <title>Admission ITH</title>
    @endisset

    <meta charset="utf-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >
    <meta
        name="csrf-token"
        content="{{ csrf_token() }}"
    >
    <meta
        name="description"
        content="{{ $description }}"
    >
    <meta
        name="keywords"
        content="{{ $keywords }}"
    >
    <meta
        name="language"
        content="id"
    >
    <meta
        name="copyright"
        content="Institut Teknologi Bacharuddin Jusuf Habibie"
    >

    <meta
        name="google"
        content="notranslate"
    />
    <meta
        property="og:title"
        content="{{ $title ?? 'Admission ITH' }}"
    >
    <meta
        property="og:description"
        content="{{ $description }}"
    >
    <meta
        property="og:image"
        content="{{ Reference::getLogo() }}"
    >
    <meta
        property="og:url"
        content="{{ url()->current() }}"
    >
    <meta
        property="og:site_name"
        content="Admission ITH"
    >
    <meta
        property="og:type"
        content="website"
    >
    <meta
        property="og:country-name"
        content="Indonesia"
    >
    <meta
        property="og:region"
        content="ID-SN"
    >

    <meta
        name="twitter:title"
        content="{{ $title ?? 'Admission ITH' }}"
    >
    <meta
        name="twitter:description"
        content="{{ $description }}"
    >
    <meta
        name="twitter:image"
        content="{{ Reference::getLogo() }}"
    >
    <meta
        name="twitter:card"
        content="summary_large_image"
    >

    <meta
        name="designer"
        content="NPE Digital"
    >

    <link
        rel="apple-touch-icon"
        sizes="180x180"
        href="/apple-touch-icon.png"
    >
    <link
        rel="icon"
        type="image/png"
        sizes="32x32"
        href="/favicon-32x32.png"
    >
    <link
        rel="icon"
        type="image/png"
        sizes="16x16"
        href="/favicon-16x16.png"
    >
    <link
        rel="manifest"
        href="/site.webmanifest"
    >
    <link
        rel="mask-icon"
        href="/safari-pinned-tab.svg"
        color="#5bbad5"
    >
    <meta
        name="msapplication-TileColor"
        content="#da532c"
    >
    <meta
        name="theme-color"
        content="#ffffff"
    >
    <link
        rel="stylesheet"
        href="https://rsms.me/inter/inter.css"
    >

    @if (!config('app.debug'))
        <script
            src="https://cdn.usefathom.com/script.js"
            data-site="ABCDEFG"
            data-spa="auto"
            defer
        ></script>
    @endif

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    @livewireStyles
    @livewireScripts
    @stack('styles')

</head>

<body {{ $attributes }}>

    @persist('notification')
        <x-notification />
    @endpersist

    <x-loader id="NPE-main-loader" />

    {{ $slot }}

    @stack('scripts')

    @if (!$lockedTheme)
        <script>
            theme = localStorage.getItem('theme');

            if (theme) {
                document.documentElement.setAttribute('data-theme', theme);
            }

            function text(str) {
                return str.replace(/&#([0-9]{1,3});/gi, function(match, numStr) {
                    var num = parseInt(numStr, 10);
                    return String.fromCharCode(num);
                });
            }
        </script>
    @endif

    <script>
        document.addEventListener('livewire:navigate', () => {
            document.getElementById('NPE-main-loader').classList.remove('hidden')
        }, {
            once: true
        })

        document.addEventListener('livewire:navigated', () => {
            document.getElementById('NPE-main-loader').classList.add('hidden')
        })
    </script>
    
</body>

</html>
