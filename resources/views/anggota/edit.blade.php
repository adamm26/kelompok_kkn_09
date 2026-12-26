@extends('layouts.app')

@section('title', 'Edit Anggota')

@section('content')
<div class="px-6 py-10">
    <form action="/anggota/{{ $anggota->id }}" method="POST" enctype="multipart/form-data"
          class="max-w-md mx-auto bg-white p-6 rounded-xl shadow space-y-3">
        @csrf
        @method('PUT')
        <h1 class="text-xl font-bold">Edit Anggota</h1>

        @foreach ($errors->all() as $error)
            <p class="text-red-600 text-sm">{{ $error }}</p>
        @endforeach

        @foreach (['nama', 'jurusan', 'jabatan'] as $f)
            <input name="{{ $f }}" value="{{ old($f, $anggota->$f) }}" placeholder="{{ ucfirst($f) }}"
                   class="w-full border rounded p-2">
        @endforeach

        @if ($anggota->foto)
            <img src="{{ asset('storage/' . $anggota->foto) }}" alt="{{ $anggota->nama }}"
                 class="w-24 h-24 rounded-full object-cover">
        @endif
        <p class="text-sm text-slate-500">Kosongkan jika tidak ingin ganti foto.</p>
        <input type="file" name="foto" accept="image/*" class="w-full">

        <textarea name="bio" placeholder="Bio" class="w-full border rounded p-2">{{ old('bio', $anggota->bio) }}</textarea>

        <button class="bg-utama hover:bg-utama-tua text-white px-4 py-2 rounded">Update</button>
        <a href="/anggota" class="ml-2 text-slate-600">Batal</a>
    </form>
</div>
@endsection