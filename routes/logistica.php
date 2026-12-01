<?php

use App\Http\Controllers\Logistica\AduanaContenedorController;
use App\Http\Controllers\Logistica\AduanaBlController;
use App\Http\Controllers\Logistica\AduanaNavieraController;
use App\Http\Controllers\Logistica\AduanaPuertoCargaController;
use App\Http\Controllers\Logistica\AduanaExtrasController;
use App\Http\Controllers\Logistica\AduanaReportesController;
use App\Http\Controllers\Logistica\AduanaExportController;
use App\Jobs\GenerateAduanaPdf;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->prefix('logistica')->name('logistica.')->group(function () {
    Route::resource('contenedores', AduanaContenedorController::class)->names('contenedores');
    Route::get('bl/scan', [App\Http\Controllers\QrScanController::class, 'index'])->name('bl.scan');
    Route::get('bl/ocr', [AduanaBlController::class, 'ocrForm'])->name('bl.ocr');
    Route::post('bl/ocr', [AduanaBlController::class, 'ocrProcess'])->name('bl.ocr.process');
    Route::resource('bl', AduanaBlController::class)->names('bl');
    Route::resource('navieras', AduanaNavieraController::class)->names('navieras');
    Route::resource('puertos', AduanaPuertoCargaController::class)->names('puertos');

    Route::get('calendario', [AduanaExtrasController::class, 'calendario'])->name('extras.calendario');
    Route::get('parte-diario', [AduanaExtrasController::class, 'parteDiario'])->name('extras.parte-diario');
    Route::get('reportes', [AduanaExtrasController::class, 'reportes'])->name('extras.reportes');
    Route::get('documentos', [AduanaExtrasController::class, 'documentos'])->name('extras.documentos');

    Route::post('extras/parte-pdf', [AduanaExtrasController::class, 'partePdf'])->name('extras.parte-pdf');
    Route::post('extras/parte-enviar', [AduanaExtrasController::class, 'parteEnviar'])->name('extras.parte-enviar');
    Route::post('extras/reportes/upload', [AduanaExtrasController::class, 'reportesUpload'])->name('extras.reportes.upload');
    Route::get('extras/reportes/{id}/show', [AduanaExtrasController::class, 'reportesShow'])->name('extras.reportes.show');
    Route::get('extras/reportes/{id}/excel', [AduanaExtrasController::class, 'reportesExcel'])->name('extras.reportes.excel');
    Route::get('extras/reportes/{id}/pdf', [AduanaExtrasController::class, 'reportesPdf'])->name('extras.reportes.pdf');
    Route::get('extras/alertas', [AduanaExtrasController::class, 'alertas'])->name('extras.alertas');
    Route::post('extras/alertas/{id}/leer', [AduanaExtrasController::class, 'marcarAlerta'])->name('extras.alertas.leer');
    Route::post('extras/alertas/leer-todas', [AduanaExtrasController::class, 'marcarTodas'])->name('extras.alertas.leer-todas');

    Route::get('dashboard', [AduanaReportesController::class, 'dashboard'])->name('extras.dashboard');
    Route::get('reportes-generales', [AduanaReportesController::class, 'reportesGenerales'])->name('extras.reportes-gene');
    Route::get('reportes-generales/excel', [AduanaReportesController::class, 'exportarExcel'])->name('extras.reportes-gene.excel');
    Route::get('reportes-generales/pdf', [AduanaReportesController::class, 'exportarPdf'])->name('extras.reportes-gene.pdf');
    Route::post('documentos/upload', [AduanaExtrasController::class, 'documentosStore'])->name('extras.documentos.store');
    Route::get('documentos/{documento}/download', [AduanaExtrasController::class, 'documentosDownload'])->name('extras.documentos.download');
    Route::delete('documentos/{documento}', [AduanaExtrasController::class, 'documentosDestroy'])->name('extras.documentos.destroy');

    Route::get('export/{modulo}/{tipo}', [AduanaExportController::class, 'export'])->name('export');

    Route::get('export/{modulo}/pdf-queue', function (string $modulo) {
        dispatch(new GenerateAduanaPdf($modulo, 'Reporte de contenedores', request()->selected));
        return response()->json(['queued' => true, 'modulo' => $modulo]);
    })->name('export.pdf-queue');
});
