<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\BandejaController;
use App\Http\Controllers\AdminController;

// Rutas de autenticación
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rutas protegidas
Route::middleware('auth')->group(function () {
    // Rutas de tickets (Alumnos)
    Route::prefix('tickets')->name('tickets.')->group(function () {
        Route::get('/', [TicketController::class, 'index'])->name('index');
        Route::get('/create', [TicketController::class, 'create'])->name('create');
        Route::post('/', [TicketController::class, 'store'])->name('store');
        Route::get('/{id}', [TicketController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [TicketController::class, 'edit'])->name('edit');
        Route::put('/{id}', [TicketController::class, 'update'])->name('update');
        Route::get('/{id}/download', [TicketController::class, 'downloadArchivo'])->name('download');
    });

    // Rutas de bandeja (Trabajadores y Administradores)
    Route::prefix('bandeja')->name('bandeja.')->group(function () {
        Route::get('/', [BandejaController::class, 'index'])->name('index');
        Route::get('/{id}/atender', [BandejaController::class, 'atender'])->name('atender');
        Route::post('/{id}/atender', [BandejaController::class, 'guardarAtencion'])->name('guardarAtencion');
        Route::get('/{id}/enviar', [BandejaController::class, 'enviar'])->name('enviar');
        Route::post('/{id}/enviar', [BandejaController::class, 'guardarEnvio'])->name('guardarEnvio');
        Route::get('/atencion/{id}/download', [BandejaController::class, 'downloadArchivo'])->name('download');
    });

    // Rutas de administración
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/{id}/asignar', [AdminController::class, 'asignar'])->name('asignar');
        Route::post('/{id}/asignar', [AdminController::class, 'guardarAsignacion'])->name('guardarAsignacion');
        Route::post('/{id}/estado', [AdminController::class, 'cambiarEstado'])->name('cambiarEstado');
    });
});
