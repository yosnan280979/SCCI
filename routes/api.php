<?php

use App\Http\Controllers\ApiController;
use Illuminate\Support\Facades\Route;

Route::post('/token', [ApiController::class, 'token'])->middleware('throttle:6,1');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [ApiController::class, 'me']);
    Route::get('/clientes', [ApiController::class, 'clientes']);
    Route::get('/clientes/{id}', [ApiController::class, 'cliente']);
    Route::get('/bills-of-lading', [ApiController::class, 'billsOfLading']);
    Route::get('/bills-of-lading/{id}', [ApiController::class, 'billOfLading']);
    Route::get('/contenedores', [ApiController::class, 'contenedores']);
    Route::get('/contenedores/{id}', [ApiController::class, 'contenedor']);
    Route::get('/alertas', [ApiController::class, 'alertas']);
    Route::get('/sugerencias', [ApiController::class, 'sugerencias']);
    Route::get('/duplicados', [ApiController::class, 'duplicados']);
    Route::get('/solicitudes', [ApiController::class, 'solicitudes']);
    Route::get('/contratos', [ApiController::class, 'contratos']);
    Route::get('/proveedores', [ApiController::class, 'proveedores']);
    Route::get('/solicitudes/{id}', [ApiController::class, 'solicitud']);
    Route::get('/contratos/{id}', [ApiController::class, 'contrato']);
    Route::get('/proveedores/{id}', [ApiController::class, 'proveedor']);
});
