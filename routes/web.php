<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PdfController;

Route::get('/', function () {
    return redirect()->route('login');
});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// Home/Dashboard
// Route::get('/dashboard', [PdfController::class, 'index'])
//     ->middleware(['auth'])
//     ->name('dashboard');

Route::get('/upload', [PdfController::class, 'create'])
    ->middleware(['auth'])
    ->name('upload');

Route::get('/dashboard/{category?}', [PdfController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');


// Upload POST
Route::post('/upload', [PdfController::class, 'store'])
    ->middleware(['auth']);

// View PDF
Route::get('/view/{id}', [PdfController::class, 'show'])
    ->middleware(['auth']);