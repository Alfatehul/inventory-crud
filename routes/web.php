<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InventarisController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Redirect halaman utama ke inventaris (HARUS LOGIN)
Route::get('/', function () {
    return redirect()->route('inventaris.index');
});

// Redirect dashboard ke inventaris (setelah login)
Route::get('/dashboard', function () {
    return redirect()->route('inventaris.index');
})->middleware(['auth'])->name('dashboard');

// Route Inventaris (CRUD) - WAJIB LOGIN
Route::middleware(['auth'])->group(function () {

    Route::resource('inventaris', InventarisController::class);

    // Profile bawaan Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Route Auth bawaan Breeze (login, register, logout)
require __DIR__.'/auth.php';

