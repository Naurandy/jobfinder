<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>JobFinder - Kabupaten Bandung</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-100">
    <header class="bg-white shadow-sm border-b-2 border-blue-500">
        <div class="max-w-7xl mx-auto py-4 px-4 text-center">
            <h1 class="text-2xl font-bold text-gray-800">JobFinder – Portal Lowongan Kerja Kabupaten Bandung</h1>
        </div>
    </header>

    <nav class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 py-3 flex justify-center space-x-8">
            @include('partials.navbar')
        </div>
    </nav>

    <main class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @yield('content')
        </div>
    </main>

    <footer class="bg-gray-800 text-white mt-10 py-6 text-center">
        <p>© 2025 JobFinder Bandung</p>
    </footer>
</body>
</html>