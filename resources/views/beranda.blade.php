@extends('layouts.app')

@section('title', 'Beranda - KKN Kelompok 09')

@section('content')
    <header class="bg-linear-to-br from-utama to-utama-tua text-white text-center px-6 py-24">
        <p class="uppercase tracking-widest text-sm">Kuliah Kerja Nyata</p>
        <h1 class="text-4xl font-bold mt-2">Kelompok 09</h1>
        <p class="mt-3">Desa (isi nama desa) · Periode (isi periode)</p>
        <a href="/anggota" class="inline-block mt-6 bg-white text-utama px-6 py-2 rounded-full font-semibold">Kenalan dengan Tim</a>
    </header>

    <section class="max-w-3xl mx-auto px-6 py-12 text-center">
        <h2 class="text-2xl font-bold">Tentang Kami</h2>
        <p class="mt-4 text-slate-600">(Tulis perkenalan singkat kelompok dan tujuan KKN di sini.)</p>
    </section>
@endsection