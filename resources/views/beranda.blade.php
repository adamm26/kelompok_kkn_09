@extends('layouts.app')

@section('title', 'Beranda - KKN Kelompok 09')

@section('content')
    <header class="bg-linear-to-br from-utama to-utama-tua text-white text-center px-6 py-24">
        <p class="uppercase tracking-widest text-sm">Kuliah Kerja Nyata</p>
        <h1 class="text-4xl font-bold mt-2">Kelompok 09</h1>
        <p class="mt-3">Desa (isi nama desa) · Periode (isi periode)</p>
        <a href="/anggota" class="inline-block mt-6 bg-white text-utama px-6 py-2 rounded-full font-semibold">Kenalan dengan Tim</a>
    </header>

    <!-- Tentang Kami -->
    <section class="max-w-5xl mx-auto px-6 py-16">
        <div class="grid md:grid-cols-2 gap-10 items-center">
            <!-- Kiri: teks -->
            <div class="text-center md:text-left">
                <h2 data-muncul class="text-5xl font-bold tracking-tight">Tentang Kami</h2>
                <p data-muncul class="mt-5 text-lg text-slate-600">(Tulis perkenalan singkat kelompok dan tujuan KKN di sini.)</p>
                <a data-muncul href="/anggota" class="inline-block mt-6 bg-utama text-white px-6 py-3 rounded-full">Lihat Semua Tim</a>
            </div>

            <!-- Kanan: foto anggota bergantian -->
            <div class="grid justify-items-center">
                @forelse ($daftar as $a)
                    <div data-slide class="col-start-1 row-start-1 text-center transition-opacity duration-700 {{ $loop->first ? '' : 'opacity-0' }}">
                        @if ($a->foto)
                            <img src="{{ asset('storage/' . $a->foto) }}" alt="{{ $a->nama }}"
                                 class="melayang h-80 max-w-full mx-auto object-contain drop-shadow-2xl">
                        @else
                            <div class="h-80 w-60 mx-auto rounded-3xl bg-utama-muda text-utama text-8xl font-bold flex items-center justify-center">
                                {{ strtoupper(mb_substr($a->nama, 0, 1)) }}
                            </div>
                        @endif
                        <p class="mt-4 font-semibold text-lg">{{ $a->nama }}</p>
                        <p class="text-sm text-slate-500">{{ $a->jabatan }} · {{ $a->jurusan }}</p>
                    </div>
                @empty
                    <p>Belum ada anggota.</p>
                @endforelse
            </div>
        </div>
    </section>

    <script>
        const slides = document.querySelectorAll('[data-slide]');
        let aktif = 0;

        if (slides.length > 1) {
            setInterval(() => {
                slides[aktif].classList.add('opacity-0');
                aktif = (aktif + 1) % slides.length;
                slides[aktif].classList.remove('opacity-0');
            }, 3000);
        }
    </script>
@endsection