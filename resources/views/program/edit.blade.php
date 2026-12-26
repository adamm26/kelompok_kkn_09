@extends('layouts.app')

@section('title', 'Edit Program')

@section('content')
<div class="px-6 py-10">
    <form action="/program/{{ $programKerja->id }}" method="POST" class="max-w-md mx-auto bg-white p-6 rounded-xl shadow space-y-3">
        @csrf
        @method('PUT')
        <h1 class="text-xl font-bold">Edit Program</h1>

        @foreach ($errors->all() as $error)
            <p class="text-red-600 text-sm">{{ $error }}</p>
        @endforeach

        <input name="nama" value="{{ old('nama', $programKerja->nama) }}" class="w-full border rounded p-2">
        <input type="date" name="tanggal" value="{{ old('tanggal', $programKerja->tanggal) }}" class="w-full border rounded p-2">
        <textarea name="deskripsi" class="w-full border rounded p-2">{{ old('deskripsi', $programKerja->deskripsi) }}</textarea>

        <button class="bg-utama text-white px-4 py-2 rounded">Update</button>
        <a href="/program" class="ml-2 text-slate-600">Batal</a>
    </form>
</div>
@endsection