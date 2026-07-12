<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Kost-Hub' }}</title>

    <!-- Baris ini SANGAT PENTING untuk memanggil Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Wajib untuk Flux UI -->
    @fluxStyles
</head>

<body class="min-h-screen bg-gray-50 font-sans antialiased">

    <!-- Di sinilah komponen Login/Register kamu akan dimunculkan -->
    {{ $slot }}

    <!-- Wajib untuk Flux UI -->
    @fluxScripts
</body>

</html>