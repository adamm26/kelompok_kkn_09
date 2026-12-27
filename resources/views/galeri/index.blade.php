@extends('layouts.app')

@section('title', 'Galeri Kegiatan')

@section('content')
<div class="max-w-5xl mx-auto px-6 py-10">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Galeri Kegiatan</h1>
    @auth
        <a href="/galeri/create" class="bg-utama text-white px-4 py-2 rounded">+ Upload</a>
    @endauth
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($daftar as $g)
            <div class="bg-white rounded-xl shadow overflow-hidden">
                <img src="{{ asset('storage/' . $g->foto) }}" alt="{{ $g->judul }}" class="w-full h-56 object-cover">
                <div class="p-4 flex justify-between items-center gap-3">
                    <p class="font-semibold">{{ $g->judul }}</p>
                    @auth
                    <a href="/galeri/{{ $g->id }}/edit" class="text-blue-600 text-sm ml-auto">Edit</a>
                    <form action="/galeri/{{ $g->id }}" method="POST" onsubmit="return confirm('Yakin mau hapus?')">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-600 text-sm">Hapus</button>
                    </form>
                </div>
            @endauth
            </div>
        @empty
            <p>Belum ada foto.</p>
        @endforelse
    </div>
</div>
@endsection