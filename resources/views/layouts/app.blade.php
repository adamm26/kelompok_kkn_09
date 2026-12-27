<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'KKN Kelompok 09')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">
    <nav class="navbar sticky top-0 z-10 shadow-sm">
        <div class="navbar-isi max-w-5xl mx-auto px-6 flex flex-wrap gap-3 justify-between items-center">
            <a href="/anggota" class="navbar-logo font-bold text-utama">KKN 09</a>

            <div class="flex flex-wrap items-center gap-3 text-sm">
                <a href="/" class="hover:text-utama">Beranda</a>
                <a href="/anggota" class="hover:text-utama">Anggota</a>
                <a href="/program" class="hover:text-utama">Program</a>
                <a href="/galeri" class="hover:text-utama">Galeri</a>
            @auth
                <a href="/anggota/create" class="bg-utama hover:bg-utama-tua text-white px-4 py-2 rounded-full">+ Tambah</a>
                <form action="/logout" method="POST">
        @csrf
        <button class="text-red-600">Logout</button>
        </form>
    @endauth
            </div>
        </div>
    </nav>

    <div class="flex-1">
        @yield('content')
    </div>

    <footer class="text-center text-sm text-slate-400 py-6">
        © {{ date('Y') }} KKN Kelompok 09
    </footer>
</body>
</html>