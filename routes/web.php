<?php

use App\Http\Controllers\AnggotaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProgramKerjaController;
use App\Http\Controllers\GaleriController;

Route::redirect('/', '/anggota');
Route::view('/', 'beranda');

Route::get('/anggota', [AnggotaController::class, 'index']);
Route::get('/galeri', [GaleriController::class, 'index']);
Route::get('/galeri/create', [GaleriController::class, 'create']);
Route::post('/galeri', [GaleriController::class, 'store']);
Route::delete('/galeri/{galeri}', [GaleriController::class, 'destroy']);
Route::get('/galeri/{galeri}/edit', [GaleriController::class, 'edit']);
Route::put('/galeri/{galeri}', [GaleriController::class, 'update']);
Route::get('/anggota/create', [AnggotaController::class, 'create']);
Route::post('/anggota', [AnggotaController::class, 'store']);
Route::get('/anggota/{anggota}/edit', [AnggotaController::class, 'edit']);
Route::put('/anggota/{anggota}', [AnggotaController::class, 'update']);
Route::delete('/anggota/{anggota}', [AnggotaController::class, 'destroy']);
Route::resource('program', ProgramKerjaController::class)
    ->except(['show'])
    ->parameters(['program' => 'programKerja']);