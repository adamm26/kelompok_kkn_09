<?php

use App\Http\Controllers\AnggotaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProgramKerjaController;

Route::redirect('/', '/anggota');
Route::view('/', 'beranda');

Route::get('/anggota', [AnggotaController::class, 'index']);
Route::get('/anggota/create', [AnggotaController::class, 'create']);
Route::post('/anggota', [AnggotaController::class, 'store']);
Route::get('/anggota/{anggota}/edit', [AnggotaController::class, 'edit']);
Route::put('/anggota/{anggota}', [AnggotaController::class, 'update']);
Route::delete('/anggota/{anggota}', [AnggotaController::class, 'destroy']);
Route::resource('program', ProgramKerjaController::class)
    ->except(['show'])
    ->parameters(['program' => 'programKerja']);