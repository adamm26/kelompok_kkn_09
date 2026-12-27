<?php

use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\ProgramKerjaController;
use Illuminate\Support\Facades\Route;

// Bisa dilihat siapa saja
Route::get('/', fn () => view('beranda', ['daftar' => \App\Models\Anggota::all()]));
Route::get('/anggota', [AnggotaController::class, 'index']);
Route::get('/program', [ProgramKerjaController::class, 'index']);
Route::get('/galeri', [GaleriController::class, 'index']);

Route::view('/login', 'login')->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

// Khusus admin
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::resource('anggota', AnggotaController::class)
        ->except(['index', 'show'])
        ->parameters(['anggota' => 'anggota']);
    Route::resource('program', ProgramKerjaController::class)
        ->except(['index', 'show'])
        ->parameters(['program' => 'programKerja']);
    Route::resource('galeri', GaleriController::class)
        ->except(['index', 'show'])
        ->parameters(['galeri' => 'galeri']);
});