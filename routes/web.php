<?php

use App\Http\Controllers\CriterionController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DocumentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::view('/profil', 'profile')->name('profile');

Route::get('/kriteria', [CriterionController::class, 'index'])->name('criteria.index');
Route::get('/kriteria/{criterion:number}', [CriterionController::class, 'show'])->name('criteria.show');

Route::get('/dokumen/{document}', [DocumentController::class, 'show'])->name('documents.show');
Route::get('/dokumen/{document}/berkas', [DocumentController::class, 'file'])->name('documents.file');
Route::get('/dokumen/{document}/unduh', [DocumentController::class, 'download'])->name('documents.download');