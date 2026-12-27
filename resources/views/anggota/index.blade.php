@extends('layouts.app')

@section('content')

    <!-- Header kelompok -->
    <header class="bg-linear-to-br from-emerald-600 to-teal-800 text-white text-center px-6 py-16">
        <p class="uppercase tracking-widestR text-sm text-emerald-100">Kuliah Kerja Nyata</p>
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

                    @auth
                    <div class="flex justify-center gap-4 mt-4 pt-4 border-t text-sm">
                        <a href="/anggota/{{ $a->id }}/edit" class="text-blue-600">Edit</a>
                        <form action="/anggota/{{ $a->id }}" method="POST"
                              onsubmit="return confirm('Yakin mau hapus?')">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600">Hapus</button>
                        </form>
                    </div>
                @endauth
                </div>
            @empty
                <p class="col-span-full text-center text-slate-500">Belum ada anggota.</p>
            @endforelse
        </div>
    </main>

@endsection