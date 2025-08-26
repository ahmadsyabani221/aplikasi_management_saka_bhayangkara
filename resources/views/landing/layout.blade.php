<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Saka Bhayangkara')</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss/dist/tailwind.min.css" rel="stylesheet">
</head>

<body class="bg-gray-100 text-gray-800">
    <nav class="bg-white shadow p-4">
        <div class="container mx-auto">
            <a href="{{ route('home') }}" class="font-bold text-xl">Saka Bhayangkara</a>
            <a href="{{ route('galeri.publik') }}" class="ml-4 text-blue-500 hover:underline">Galeri</a>
        </div>
    </nav>

    <main class="py-8">
        @yield('content')
    </main>

    <footer class="bg-white border-t p-4 text-center">
        &copy; {{ date('Y') }} Saka Bhayangkara. All rights reserved.
    </footer>
</body>

</html>
