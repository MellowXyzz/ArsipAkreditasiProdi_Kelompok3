<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CriterionController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::view('/profil', 'profile')->name('profile');

Route::get('/kriteria', [CriterionController::class, 'index'])->name('criteria.index');
Route::get('/kriteria/{criterion:number}', [CriterionController::class, 'show'])->name('criteria.show');

Route::get('/dokumen/{document}', [DocumentController::class, 'show'])->name('documents.show');
Route::get('/dokumen/{document}/berkas', [DocumentController::class, 'file'])->name('documents.file');
Route::get('/dokumen/{document}/unduh', [DocumentController::class, 'download'])->name('documents.download');

Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('admin.login.store');

Route::middleware(['auth', 'can:access-admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
    Route::get('/', [AdminController::class, 'dashboard'])->name('index');
    Route::resource('dokumen', AdminController::class)
        ->parameters(['dokumen' => 'dokumen'])
        ->except(['show'])
        ->names('documents');
});

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/dashboard', function () {
    return Auth::user()->is_admin
        ? redirect()->route('admin.index')
        : view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
