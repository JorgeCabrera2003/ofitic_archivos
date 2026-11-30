<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AsistenciaController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Route::post('/check-fingerprint', [AsistenciaController::class, 'store']);

use App\Http\Controllers\Api\MigracionExportController;

Route::prefix('migracion')->group(function () {
    Route::get('/manifest', [MigracionExportController::class, 'manifest'])->name('api.migracion.manifest');
    Route::get('/archivo/{id}', [MigracionExportController::class, 'downloadArchivo'])->name('api.migracion.archivo');
});
