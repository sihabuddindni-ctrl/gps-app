<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- 👇 CSS UNTUK PETA DITAMBAHKAN DI SINI 👇 -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100">
        @include('layouts.navigation')

        <!-- Page Heading -->
        @isset($header)
            <header class="bg-white shadow">
                <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <!-- Sidebar -->
        <aside class="h-screen w-64 bg-white p-4 shadow-md">
            <h2 class="mb-4 text-lg font-bold">Menu</h2>
            <nav class="space-y-2">
                <a href="{{ route('dashboard') }}" class="block rounded p-2 hover:bg-gray-200">Dashboard</a>
                {{-- <a href="{{ route('devices.index') }}" class="block rounded p-2 hover:bg-gray-200">Perangkat</a> --}}
                {{-- <a href="{{ route('tracking.index') }}" class="block rounded p-2 hover:bg-gray-200">Pelacakan</a> --}}
                <a href="{{ route('profile.edit') }}" class="block rounded p-2 hover:bg-gray-200">Profil</a>
            </nav>
        </aside>

        <!-- Page Content -->
        <main>
            {{ $slot }}
        </main>
    </div>

    <!-- 👇 JAVASCRIPT UNTUK PETA DITAMBAHKAN DI SINI 👇 -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    @stack('scripts')

</body>

</html>
