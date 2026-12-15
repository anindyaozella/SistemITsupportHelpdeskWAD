<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TechnicianController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate']);
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [TechnicianController::class, 'index'])->name('dashboard');
    Route::get('/teknisi', [TechnicianController::class, 'index'])->name('technicians.index');
    Route::post('/teknisi', [TechnicianController::class, 'store'])->name('technicians.store');
    Route::put('/teknisi/{technician}', [TechnicianController::class, 'update'])->name('technicians.update');
    Route::delete('/teknisi/{technician}', [TechnicianController::class, 'destroy'])->name('technicians.destroy');
    Route::view('/keahlian', 'technicians.skills')->name('skills');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::get('/api/teknisi', function () {
    return response()->json(\App\Models\Technician::all());
});