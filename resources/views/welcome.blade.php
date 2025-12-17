<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admission ITH</title>

{{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}
</head>
<body class="bg-gray-100">

    <h1 style="text-align:center; margin:20px 0;">
        Website Admission ITH
    </h1>

    {{-- Memanggil komponen landing --}}
    <div style="padding:40px;">
        @include('components.landing.card', [
            'title' => 'Pendaftaran Mahasiswa Baru ITH',
            'description' => 'Silakan daftar untuk mengikuti seleksi jalur mandiri Institut Teknologi B.J. Habibie.',
            'button' => [
                'text' => 'Daftar Sekarang',
                'route' => 'register'
                ]

])

<x-landing.more />



</body>
</html>
