<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PersonalController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RegistroController;
use App\Http\Controllers\TipoController;
use App\Http\Controllers\JobController;

// ========== RUTAS DE LOGIN/LOGOUT ==========
Route::get('/', [AuthController::class, 'loginView'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ========== RUTAS EXCLUSIVAS PARA ADMIN ==========
Route::middleware(['auth', 'role:admin', 'user.status'])->group(function () {
    // Módulo Personal
    Route::get('/personal', [PersonalController::class, 'index'])->name('personal.index');
    Route::get('/personal/create', [PersonalController::class, 'create'])->name('personal.create');
    Route::post('/personal', [PersonalController::class, 'store'])->name('personal.store');
    Route::get('/personal/{id}/edit', [PersonalController::class, 'edit'])->name('personal.edit');
    Route::put('/personal/{id}', [PersonalController::class, 'update'])->name('personal.update');
    Route::patch('/personal/{id}', [PersonalController::class, 'destroy'])->name('personal.destroy');
    Route::get('/personal/deleted', [PersonalController::class, 'deleted'])->name('personal.deleted');
    Route::patch('/personal/deleted/{id}', [PersonalController::class, 'restore'])->name('personal.restore');

    Route::get('/buscar-cliente/{cedula}', [PersonalController::class, 'buscarCliente']);
});

// ========== RUTAS PARA ADMIN Y EDITOR ==========
Route::middleware(['auth', 'role:admin|editor', 'user.status'])->group(function () {
    // Módulo Tipos
    Route::prefix('tipos')->group(function () {
        Route::get('/', [TipoController::class, 'index'])->name('tipos.index');
        Route::get('/create', [TipoController::class, 'create'])->name('tipos.create');
        Route::post('/', [TipoController::class, 'store'])->name('tipos.store');
        Route::get('/{id}/edit', [TipoController::class, 'edit'])->name('tipos.edit');
        Route::put('/{id}', [TipoController::class, 'update'])->name('tipos.update');
        Route::patch('/{id}', [TipoController::class, 'destroy'])->name('tipos.destroy');
        Route::get('/deleted', [TipoController::class, 'deleted'])->name('tipos.deleted');
        Route::patch('/deleted/{id}', [TipoController::class, 'restore'])->name('tipos.restore');
    });
});

// ========== RUTAS PARA TODOS LOS USUARIOS AUTENTICADOS ==========
Route::middleware(['auth', 'user.status'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Perfil de usuario
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // ================== MÓDULO REGISTRO ==================

    // Acceso para todos los roles (user, editor, admin)
    Route::get('registro/', [RegistroController::class, 'index'])->name('registro.index');
    Route::get('registro/create', [RegistroController::class, 'create'])->name('registro.create');
    Route::post('registro/', [RegistroController::class, 'store'])->name('registro.store');
    Route::get('registro/{id}/archivos', [RegistroController::class, 'getArchivos'])->name('registro.archivos');
    Route::get('registro/archivo/{id}/descargar', [RegistroController::class, 'downloadArchivo'])->name('registro.downloadArchivo');

    // Acceso solo para admin y editor
    Route::middleware(['role:admin|editor'])->group(function () {
        Route::get('registro/{id}/edit', [RegistroController::class, 'edit'])->name('registro.edit');
        Route::put('registro/{id}', [RegistroController::class, 'update'])->name('registro.update');
        Route::patch('registro/{id}', [RegistroController::class, 'destroy'])->name('registro.destroy');
        Route::get('registro/deleted', [RegistroController::class, 'deleted'])->name('registro.deleted');
        Route::patch('registro/deleted/{id}', [RegistroController::class, 'restore'])->name('registro.restore');

        Route::prefix('jobs')->group(function () {
        Route::get('/', [JobController::class, 'index'])->name('jobs.index');
        Route::get('/create', [JobController::class, 'create'])->name('jobs.create');
        Route::post('/', [JobController::class, 'store'])->name('jobs.store');
        Route::get('/{id}/edit', [JobController::class, 'edit'])->name('jobs.edit');
        Route::put('/{id}', [JobController::class, 'update'])->name('jobs.update');
        Route::patch('/{id}/toggle-gobernacion', [JobController::class, 'toggleGobernacion'])->name('jobs.toggleGobernacion');
        Route::patch('/{id}', [JobController::class, 'destroy'])->name('jobs.destroy');
        Route::get('/deleted', [JobController::class, 'deleted'])->name('jobs.deleted');
        Route::patch('/deleted/{id}', [JobController::class, 'restore'])->name('jobs.restore');
    });

    });

    

    // ================== MÓDULO REPORTES ==================
    Route::prefix('reportes')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('reportes.index');
        Route::post('/generar', [ReportController::class, 'generarReporte'])->name('reportes.generar');
        Route::post('/descargar-pdf', [ReportController::class, 'descargarPDF'])->name('reportes.descargar-pdf');
        Route::post('/descargar-excel', [ReportController::class, 'descargarExcel'])->name('reportes.descargar-excel');
    });
});