<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Anggota</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900 p-6">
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

        <button class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
        <a href="/anggota" class="ml-2 text-gray-600">Batal</a>
    </form>
</body>
</html>