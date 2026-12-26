@extends('layouts.app')

@section('title', 'Tambah Anggota')

@section('content')
<div class="px-6 py-10">
    <form action="/anggota" method="POST" enctype="multipart/form-data"
          class="max-w-md mx-auto bg-white p-6 rounded-xl shadow space-y-3">
        @csrf
        <h1 class="text-xl font-bold">Tambah Anggota</h1>

        @foreach ($errors->all() as $error)
            <p class="text-red-600 text-sm">{{ $error }}</p>
        @endforeach

        @foreach (['nama', 'jurusan', 'jabatan'] as $f)
            <input name="{{ $f }}" value="{{ old($f) }}" placeholder="{{ ucfirst($f) }}"
                   class="w-full border rounded p-2">
        @endforeach

        <input type="file" name="foto" accept="image/*" class="w-full">
        <textarea name="bio" placeholder="Bio" class="w-full border rounded p-2">{{ old('bio') }}</textarea>

        <button class="bg-utama hover:bg-utama-tua text-white px-4 py-2 rounded">Simpan</button>
        <a href="/anggota" class="ml-2 text-gray-600">Batal</a>
    </form>
    </div>
@endsection