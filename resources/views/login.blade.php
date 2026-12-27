@extends('layouts.app')

@section('title', 'Login Admin')

@section('content')
<div class="px-6 py-10">
    <form action="/login" method="POST" class="max-w-sm mx-auto bg-white p-6 rounded-xl shadow space-y-3">
        @csrf
        <h1 class="text-xl font-bold">Login Admin</h1>
        @foreach ($errors->all() as $error)
            <p class="text-red-600 text-sm">{{ $error }}</p>
        @endforeach
        <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" class="w-full border rounded p-2">
        <input type="password" name="password" placeholder="Password" class="w-full border rounded p-2">
        <button class="bg-utama text-white px-4 py-2 rounded">Masuk</button>
    </form>
</div>
@endsection