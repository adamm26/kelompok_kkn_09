<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>KKN Kelompok 09</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800">

    <!-- Navbar -->
    <nav class="navbar sticky top-0 z-10 shadow-sm">
    <div class="navbar-isi max-w-5xl mx-auto px-6 flex justify-between items-center">
            <a href="/anggota" class="navbar-logo font-bold text-utama">KKN 09</a>
            <div class="flex items-center gap-4 text-sm">
                <a href="#anggota" class="hover:text-utama">Anggota</a>
                <a href="/anggota/create" class="bg-utama hover:bg-utama-tua text-white px-4 py-2 rounded-full">+ Tambah</a>
            </div>
        </div>
    </nav>

    <!-- Header kelompok -->
    <header class="bg-linear-to-br from-emerald-600 to-teal-800 text-white text-center px-6 py-16">
        <p class="uppercase tracking-widest text-sm text-emerald-100">Kuliah Kerja Nyata</p>
        <h1 class="text-4xl font-bold mt-2">Kelompok 09</h1>
        <p class="mt-3 text-emerald-50">Desa (isi nama desa) · Periode (isi periode)</p>
        <span class="inline-block mt-5 bg-white/20 px-4 py-1 rounded-full text-sm">{{ $daftar->count() }} anggota</span>
    </header>

    <!-- Kartu anggota -->
    <main id="anggota" class="max-w-5xl mx-auto px-6 py-12 scroll-mt-16">
        <h2 class="text-2xl font-bold text-center mb-8">Tim Kami</h2>

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($daftar as $a)
                <div class="bg-white rounded-2xl shadow-sm hover:shadow-xl hover:-translate-y-1 transition p-6 text-center">
                    @if ($a->foto)
                        <img src="{{ asset('storage/' . $a->foto) }}" alt="{{ $a->nama }}"
                             class="w-32 h-32 mx-auto rounded-full object-cover ring-4 ring-emerald-100">
                    @else
                        <div class="w-32 h-32 mx-auto rounded-full bg-emerald-100 text-emerald-700 text-4xl font-bold flex items-center justify-center">
                            {{ strtoupper(mb_substr($a->nama, 0, 1)) }}
                        </div>
                    @endif

                    <h3 class="mt-4 text-lg font-semibold">{{ $a->nama }}</h3>
                    <span class="inline-block mt-1 bg-emerald-50 text-emerald-700 text-xs px-3 py-1 rounded-full">{{ $a->jabatan }}</span>
                    <p class="mt-2 text-sm text-slate-500">{{ $a->jurusan }}</p>
                    <p class="mt-3 text-sm">{{ $a->bio }}</p>

                    <div class="flex justify-center gap-4 mt-4 pt-4 border-t text-sm">
                        <a href="/anggota/{{ $a->id }}/edit" class="text-blue-600">Edit</a>
                        <form action="/anggota/{{ $a->id }}" method="POST"
                              onsubmit="return confirm('Yakin mau hapus?')">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600">Hapus</button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="col-span-full text-center text-slate-500">Belum ada anggota.</p>
            @endforelse
        </div>
    </main>

    <footer class="text-center text-sm text-slate-400 py-6">
        © {{ date('Y') }} KKN Kelompok 09
    </footer>
</body>
</html>