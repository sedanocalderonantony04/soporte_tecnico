<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SupportTicketController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;

// Ruta pública
Route::get('/', function () {
    return view('welcome');
});

// Rutas para usuarios autenticados
Route::middleware(['auth'])->group(function () {
    Route::resource('tickets', SupportTicketController::class);

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Rutas de perfil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Rutas administrativas
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/tickets', [AdminController::class, 'index'])->name('admin.tickets');
    Route::patch('/tickets/{ticket}/status', [AdminController::class, 'updateStatus'])->name('admin.tickets.updateStatus');
});

require __DIR__.'/auth.php';