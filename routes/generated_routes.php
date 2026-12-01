<?php

// Rutas generadas automáticamente

// Routes for Area
Route::resource('area', AreaController::class);
Route::get('area/data', [AreaController::class, 'index'])->name('area.data');
Route::get('area/export', [AreaController::class, 'export'])->name('area.export');
Route::post('area/export/process', [AreaController::class, 'exportProcess'])->name('area.export.process');
Route::get('area/pdf', [AreaController::class, 'pdf'])->name('area.pdf');

// Routes for AsigPorSolic
Route::resource('asigporsolic', AsigPorSolicController::class);
Route::get('asigporsolic/data', [AsigPorSolicController::class, 'index'])->name('asigporsolic.data');
Route::get('asigporsolic/export', [AsigPorSolicController::class, 'export'])->name('asigporsolic.export');
Route::post('asigporsolic/export/process', [AsigPorSolicController::class, 'exportProcess'])->name('asigporsolic.export.process');
Route::get('asigporsolic/pdf', [AsigPorSolicController::class, 'pdf'])->name('asigporsolic.pdf');

// Routes for Asignacion
Route::resource('asignacion', AsignacionController::class);
Route::get('asignacion/data', [AsignacionController::class, 'index'])->name('asignacion.data');
Route::get('asignacion/export', [AsignacionController::class, 'export'])->name('asignacion.export');
Route::post('asignacion/export/process', [AsignacionController::class, 'exportProcess'])->name('asignacion.export.process');
Route::get('asignacion/pdf', [AsignacionController::class, 'pdf'])->name('asignacion.pdf');

// Routes for BalanceCenter
Route::resource('balancecenter', BalanceCenterController::class);
Route::get('balancecenter/data', [BalanceCenterController::class, 'index'])->name('balancecenter.data');
Route::get('balancecenter/export', [BalanceCenterController::class, 'export'])->name('balancecenter.export');
Route::post('balancecenter/export/process', [BalanceCenterController::class, 'exportProcess'])->name('balancecenter.export.process');
Route::get('balancecenter/pdf', [BalanceCenterController::class, 'pdf'])->name('balancecenter.pdf');

// Routes for Banco
Route::resource('banco', BancoController::class);
Route::get('banco/data', [BancoController::class, 'index'])->name('banco.data');
Route::get('banco/export', [BancoController::class, 'export'])->name('banco.export');
Route::post('banco/export/process', [BancoController::class, 'exportProcess'])->name('banco.export.process');
Route::get('banco/pdf', [BancoController::class, 'pdf'])->name('banco.pdf');

// Routes for Cache
Route::resource('cache', CacheController::class);
Route::get('cache/data', [CacheController::class, 'index'])->name('cache.data');
Route::get('cache/export', [CacheController::class, 'export'])->name('cache.export');
Route::post('cache/export/process', [CacheController::class, 'exportProcess'])->name('cache.export.process');
Route::get('cache/pdf', [CacheController::class, 'pdf'])->name('cache.pdf');

// Routes for CacheLock
Route::resource('cachelock', CacheLockController::class);
Route::get('cachelock/data', [CacheLockController::class, 'index'])->name('cachelock.data');
Route::get('cachelock/export', [CacheLockController::class, 'export'])->name('cachelock.export');
Route::post('cachelock/export/process', [CacheLockController::class, 'exportProcess'])->name('cachelock.export.process');
Route::get('cachelock/pdf', [CacheLockController::class, 'pdf'])->name('cachelock.pdf');

// Routes for Capacidad
Route::resource('capacidad', CapacidadController::class);
Route::get('capacidad/data', [CapacidadController::class, 'index'])->name('capacidad.data');
Route::get('capacidad/export', [CapacidadController::class, 'export'])->name('capacidad.export');
Route::post('capacidad/export/process', [CapacidadController::class, 'exportProcess'])->name('capacidad.export.process');
Route::get('capacidad/pdf', [CapacidadController::class, 'pdf'])->name('capacidad.pdf');

// Routes for Carga
Route::resource('carga', CargaController::class);
Route::get('carga/data', [CargaController::class, 'index'])->name('carga.data');
Route::get('carga/export', [CargaController::class, 'export'])->name('carga.export');
Route::post('carga/export/process', [CargaController::class, 'exportProcess'])->name('carga.export.process');
Route::get('carga/pdf', [CargaController::class, 'pdf'])->name('carga.pdf');

// Routes for Claim
Route::resource('claim', ClaimController::class);
Route::get('claim/data', [ClaimController::class, 'index'])->name('claim.data');
Route::get('claim/export', [ClaimController::class, 'export'])->name('claim.export');
Route::post('claim/export/process', [ClaimController::class, 'exportProcess'])->name('claim.export.process');
Route::get('claim/pdf', [ClaimController::class, 'pdf'])->name('claim.pdf');

// Routes for Classification
Route::resource('classification', ClassificationController::class);
Route::get('classification/data', [ClassificationController::class, 'index'])->name('classification.data');
Route::get('classification/export', [ClassificationController::class, 'export'])->name('classification.export');
Route::post('classification/export/process', [ClassificationController::class, 'exportProcess'])->name('classification.export.process');
Route::get('classification/pdf', [ClassificationController::class, 'pdf'])->name('classification.pdf');

// Routes for Cliente
Route::resource('cliente', ClienteController::class);
Route::get('cliente/data', [ClienteController::class, 'index'])->name('cliente.data');
Route::get('cliente/export', [ClienteController::class, 'export'])->name('cliente.export');
Route::post('cliente/export/process', [ClienteController::class, 'exportProcess'])->name('cliente.export.process');
Route::get('cliente/pdf', [ClienteController::class, 'pdf'])->name('cliente.pdf');

// Routes for Contrato
Route::resource('contrato', ContratoController::class);
Route::get('contrato/data', [ContratoController::class, 'index'])->name('contrato.data');
Route::get('contrato/export', [ContratoController::class, 'export'])->name('contrato.export');
Route::post('contrato/export/process', [ContratoController::class, 'exportProcess'])->name('contrato.export.process');
Route::get('contrato/pdf', [ContratoController::class, 'pdf'])->name('contrato.pdf');

// Routes for ContratoDescription
Route::resource('contratodescription', ContratoDescriptionController::class);
Route::get('contratodescription/data', [ContratoDescriptionController::class, 'index'])->name('contratodescription.data');
Route::get('contratodescription/export', [ContratoDescriptionController::class, 'export'])->name('contratodescription.export');
Route::post('contratodescription/export/process', [ContratoDescriptionController::class, 'exportProcess'])->name('contratodescription.export.process');
Route::get('contratodescription/pdf', [ContratoDescriptionController::class, 'pdf'])->name('contratodescription.pdf');

// Routes for ContratoSuministro
Route::resource('contratosuministro', ContratoSuministroController::class);
Route::get('contratosuministro/data', [ContratoSuministroController::class, 'index'])->name('contratosuministro.data');
Route::get('contratosuministro/export', [ContratoSuministroController::class, 'export'])->name('contratosuministro.export');
Route::post('contratosuministro/export/process', [ContratoSuministroController::class, 'exportProcess'])->name('contratosuministro.export.process');
Route::get('contratosuministro/pdf', [ContratoSuministroController::class, 'pdf'])->name('contratosuministro.pdf');

// Routes for ControlUsuario
Route::resource('controlusuario', ControlUsuarioController::class);
Route::get('controlusuario/data', [ControlUsuarioController::class, 'index'])->name('controlusuario.data');
Route::get('controlusuario/export', [ControlUsuarioController::class, 'export'])->name('controlusuario.export');
Route::post('controlusuario/export/process', [ControlUsuarioController::class, 'exportProcess'])->name('controlusuario.export.process');
Route::get('controlusuario/pdf', [ControlUsuarioController::class, 'pdf'])->name('controlusuario.pdf');

// Routes for CreditLine
Route::resource('creditline', CreditLineController::class);
Route::get('creditline/data', [CreditLineController::class, 'index'])->name('creditline.data');
Route::get('creditline/export', [CreditLineController::class, 'export'])->name('creditline.export');
Route::post('creditline/export/process', [CreditLineController::class, 'exportProcess'])->name('creditline.export.process');
Route::get('creditline/pdf', [CreditLineController::class, 'pdf'])->name('creditline.pdf');

