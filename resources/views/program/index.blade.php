@extends('layouts.app')

@section('title', 'Program Kerja')

@section('content')
<div class="max-w-3xl mx-auto px-6 py-10">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Program Kerja</h1>
    @auth
        <a href="/program/create" class="bg-utama text-white px-4 py-2 rounded">+ Tambah</a>
    @endauth
    </div>

    @forelse ($daftar as $p)
        <div class="bg-white rounded-xl shadow p-5 mb-4">
            <h2 class="font-semibold">{{ $p->nama }}</h2>
            <p class="text-sm text-slate-500">{{ $p->tanggal ?? 'Belum dijadwalkan' }}</p>
            <p class="mt-2">{{ $p->deskripsi }}</p>
        @auth
        <div class="flex gap-4 mt-3 text-sm">
            <a href="/program/{{ $p->id }}/edit" class="text-blue-600">Edit</a>
            <form action="/program/{{ $p->id }}" method="POST"
                onsubmit="return confirm('Yakin mau hapus?')">
                @csrf
                @method('DELETE')
                <button class="text-red-600">Hapus</button>
            </form>
        </div>
        @endauth
        </div>
    @empty
        <p>Belum ada program kerja.</p>
    @endforelse
</div>
@endsection