<?php
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\users;

Route::get('/', function () {
    return view('home');
});

Route::get('/nilai', [NilaiController::class, 'index']);

Route::get('/siswa', [SiswaController::class, 'index']);
