<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->middleware(['auth', 'verified'])->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
        // To show the logged-in user's profile
    Route::get('/profile/index', [ProfileController::class, 'index'])->name('profile.index');
    // To show the logged-in user's profile
    Route::get('/profile/show', [ProfileController::class, 'show'])->name('profile.show');

    // To display the form to edit the logged-in user's profile
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');

    // To submit the updated profile data
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // To delete the user's account (use with caution!)
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Resource routes for EmpresaController
Route::resource('empresa', \App\Http\Controllers\EmpresaController::class)
    ->middleware(['auth', 'verified'])
    ->names([
        'index' => 'empresa.index',
        'create' => 'empresa.create',
        'store' => 'empresa.store',
        'show' => 'empresa.show',
        'edit' => 'empresa.edit',
        'update' => 'empresa.update',
        'destroy' => 'empresa.destroy',
    ]);

require __DIR__.'/auth.php';
