@extends('layouts.app')

@section('title', 'Upload Foto')

@section('content')
<div class="px-6 py-10">
    <form action="/galeri" method="POST" enctype="multipart/form-data"
          class="max-w-md mx-auto bg-white p-6 rounded-xl shadow space-y-3">
        @csrf
        <h1 class="text-xl font-bold">Upload Foto</h1>

        @foreach ($errors->all() as $error)
            <p class="text-red-600 text-sm">{{ $error }}</p>
        @endforeach

        <input name="judul" value="{{ old('judul') }}" placeholder="Judul kegiatan" class="w-full border rounded p-2">
        <input type="file" name="foto" accept="image/*" class="w-full">

        <button class="bg-utama text-white px-4 py-2 rounded">Upload</button>
        <a href="/galeri" class="ml-2 text-slate-600">Batal</a>
    </form>
</div>
@endsection