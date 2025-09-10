<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AsistenciaController;
use App\Http\Controllers\ArchivoController;
use App\Http\Controllers\PersonalController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SolicitudController;
use App\Http\Controllers\RegistroController;
use App\Http\Controllers\TipoController;

// Rutas de login/logout
Route::get('/', [AuthController::class, 'loginView'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rutas de asistencia
// Route::get('/asistencia', [AsistenciaController::class, 'form'])->name('asistencia.form');
// Route::post('/asistencia/store', [AsistenciaController::class, 'store'])->name('asistencia.store');
// Route::post('/validar-usuario', [AsistenciaController::class, 'validar']);

// Ruta para obtener el último registro en tiempo real
// Route::get('/asistencia/ultimo', [AsistenciaController::class, 'getLastAsistencia'])->name('asistencia.getLastAsistencia');

// Rutas protegidas para usuarios autenticados y con rol de administrador
Route::middleware(['auth', 'role:admin', 'user.status'])->group(function () {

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

Route::prefix('tipos')->middleware(['auth', 'role:admin|archivista', 'user.status'])->group(function () {
    Route::get('/', [TipoController::class, 'index'])->name('tipos.index');
    Route::get('/create', [TipoController::class, 'create'])->name('tipos.create');
    Route::post('/', [TipoController::class, 'store'])->name('tipos.store');
    Route::get('/{id}/edit', [TipoController::class, 'edit'])->name('tipos.edit');
    Route::put('/{id}', [TipoController::class, 'update'])->name('tipos.update');
    Route::patch('/{id}', [TipoController::class, 'destroy'])->name('tipos.destroy');
    Route::get('/deleted', [TipoController::class, 'deleted'])->name('tipos.deleted');
    Route::patch('/deleted/{id}', [TipoController::class, 'restore'])->name('tipos.restore');
});

Route::prefix('registro')->middleware(['auth'])->group(function () {
    Route::get('/', [RegistroController::class, 'index'])->name('registro.index');
    Route::get('/create', [RegistroController::class, 'create'])->name('registro.create');
    Route::post('/', [RegistroController::class, 'store'])->name('registro.store');
    Route::get('/{id}/edit', [RegistroController::class, 'edit'])->name('registro.edit');
    Route::put('/{id}', [RegistroController::class, 'update'])->name('registro.update');
    Route::patch('/{id}', [RegistroController::class, 'destroy'])->name('registro.destroy');
    Route::get('/deleted', [RegistroController::class, 'deleted'])->name('registro.deleted');
    Route::patch('/deleted/{id}', [RegistroController::class, 'restore'])->name('registro.restore');
    // Ruta para obtener archivos de un registro
    Route::get('/{id}/archivos', [RegistroController::class, 'getArchivos'])->name('registro.archivos');

    // Ruta para descargar archivos
    Route::get('/archivo/{id}/descargar', [RegistroController::class, 'downloadArchivo'])->name('registro.downloadArchivo');
});

Route::prefix('solicitud')->middleware(['auth', 'user.status'])->group(function () {
    Route::get('/', [SolicitudController::class, 'index'])->name('solicitud.index');
    Route::get('/create', [SolicitudController::class, 'create'])->name('solicitud.create');
    Route::post('/', [SolicitudController::class, 'store'])->name('solicitud.store');

    // Mostrar detalles de una solicitud
    Route::get('/{solicitud}', [SolicitudController::class, 'show'])->name('solicitud.show');

    // Actualizar estado de una solicitud
    Route::post('/{solicitud}/estado', [SolicitudController::class, 'updateStatus'])->name('solicitud.updateStatus');

    // Rutas antiguas (pueden mantenerse para compatibilidad)
    Route::post('/{id}/aprobar', [SolicitudController::class, 'aprobarSolicitud'])->middleware('role:admin|editor')->name('solicitud.aprobar');
    Route::post('/{id}/denegar', [SolicitudController::class, 'denegarSolicitud'])->middleware('role:admin|editor')->name('solicitud.denegar');
});

Route::prefix('reportes')->middleware(['auth', 'user.status'])->group(function () {
    Route::get('/', [ReportController::class, 'index'])->name('reportes.index');
    Route::post('/generar', [ReportController::class, 'generarReporte'])->name('reportes.generar');
    // Rutas de reportes (modificar estas líneas)
    Route::post('/descargar-pdf', [ReportController::class, 'descargarPDF'])->name('reportes.descargar-pdf');
    Route::post('/descargar-excel', [ReportController::class, 'descargarExcel'])->name('reportes.descargar-excel');
});

Route::middleware(['auth', 'user.status'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});
