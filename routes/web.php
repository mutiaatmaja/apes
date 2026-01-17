<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\MuridController;
use App\Http\Controllers\AspirasiController;
Route::get('/', function () {
    return view('welcome');
});

Auth::routes(['register' => false]);

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::resource('kategori', KategoriController::class)->middleware('auth');
Route::resource('murid', MuridController::class)->middleware('auth');

Route::get('aspirasi', [AspirasiController::class, 'index'])->name('aspirasi.index');
Route::get('aspirasi/create', [AspirasiController::class, 'create'])->name('aspirasi.create');
Route::post('aspirasi', [AspirasiController::class, 'store'])->name('aspirasi.store');
Route::delete('aspirasi/{aspirasi}', [AspirasiController::class, 'destroy'])->name('aspirasi.destroy')->middleware('auth');
Route::get('aspirasi/{aspirasi}/edit', [AspirasiController::class, 'edit'])
    ->name('aspirasi.edit')
    ->middleware('auth');
Route::put('aspirasi/{aspirasi}', [AspirasiController::class, 'update'])
    ->name('aspirasi.update')
    ->middleware('auth');