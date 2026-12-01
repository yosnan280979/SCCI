<?php

use App\Http\Controllers\UserPermissionController;

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HealthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\IntelligenceController;
use App\Http\Controllers\AiAssistantController;
use App\Http\Controllers\AiAlertaController;
use App\Http\Controllers\AiSugerenciaController;
use App\Http\Controllers\AiDuplicadoController;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\AiImportController;
use App\Http\Controllers\AiWebhookController;
use App\Http\Controllers\FirmaController;
use App\Http\Controllers\MejorasController;
use App\Http\Controllers\AprobacionController;
use App\Http\Controllers\ApiController;
use App\Http\Controllers\AvanzadoController;
use App\Http\Controllers\MiTrabajoController;
use App\Http\Controllers\NormalizacionController;
use App\Http\Controllers\PlataformaController;
use App\Http\Controllers\ColumnasController;
use App\Http\Controllers\EnterpriseController;
use App\Http\Controllers\WavesController;
use App\Http\Controllers\WavesAiController;
use App\Http\Controllers\DatosRelacionadosController;

// Solicitudes
use App\Http\Controllers\SolicitudController;
use App\Http\Controllers\DescripcionSolicitudController;
use App\Http\Controllers\SolicitudProveedorController;
use App\Http\Controllers\AsigPorSolicController;

// Contratos
use App\Http\Controllers\ContratoController;
use App\Http\Controllers\ContratoSuministroController;
use App\Http\Controllers\DescripcionContratoController;
use App\Http\Controllers\DatosSOEController;
use App\Http\Controllers\DatosCCController;
use App\Http\Controllers\DatosCttoSuministroController;
use App\Http\Controllers\CttoCVICttoSumController;
use App\Http\Controllers\SolCttoController;

// Logística

// Proveedores
use App\Http\Controllers\ProviderController;
use App\Http\Controllers\DatosBancosProveedorController;
use App\Http\Controllers\DatosPersonalExtranjeroController;
use App\Http\Controllers\DatosPersonalCubanoController;
use App\Http\Controllers\ProveedorMarcaController;
use App\Http\Controllers\ProveedorEmpImpController;
use App\Http\Controllers\ProveedorSalirMercadoController;
use App\Http\Controllers\ProveedorDITECController;
use App\Http\Controllers\TipoProductoProveedorController;
use App\Http\Controllers\PaisesProveedorController;
use App\Http\Controllers\DocPorProveedorController;

// Clientes FGNE
use App\Http\Controllers\ClienteFgneController;

// Clientes ESTATALES
use App\Http\Controllers\ClienteEstatalController;

// DITEC
use App\Http\Controllers\DITECController;

// Pagos (Finanzas)
use App\Http\Controllers\PagoClienteController;

// Operaciones (Salidas al Mercado)
use App\Http\Controllers\SalidaMercadoController;

// Control de Usuarios
use App\Http\Controllers\ControlUsuarioController;

// Nomencladores
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\MinisterioController;
use App\Http\Controllers\EmpresaImportadoraController;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\PaisController;
use App\Http\Controllers\BancoController;
use App\Http\Controllers\CurrencyController;
use App\Http\Controllers\FinancingSourceController;
use App\Http\Controllers\CreditLineController;
use App\Http\Controllers\OperationTypeController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\CapacidadController;
use App\Http\Controllers\TipoProductoGeneralController;
use App\Http\Controllers\TipoProductoController;
use App\Http\Controllers\TipoCttoCubanoController;
use App\Http\Controllers\TipoRespuestaController;
use App\Http\Controllers\MomentoCCController;
use App\Http\Controllers\MomentoSOEController;
use App\Http\Controllers\NomencladorActualizarController;
use App\Http\Controllers\SpecialistController;
use App\Http\Controllers\UserTypeController;
use App\Http\Controllers\OSDEController;
use App\Http\Controllers\AreaController;
use App\Http\Controllers\BalanceCenterController;
use App\Http\Controllers\ClassificationController;
use App\Http\Controllers\TipoProveedorController;

// Usuarios
use App\Http\Controllers\UserController;

// Infraestructura / sistema
use App\Http\Controllers\AsignacionController;
use App\Http\Controllers\CacheController;
use App\Http\Controllers\CacheLockController;
use App\Http\Controllers\DtpropertyController;
use App\Http\Controllers\FailedJobController;
use App\Http\Controllers\JobBatchController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\MigrationController;
use App\Http\Controllers\PasswordResetTokenController;
use App\Http\Controllers\SessionController;

// Permisos
use App\Http\Controllers\PermissionController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Autenticación (anti fuerza bruta: máx. 5 intentos por minuto por IP+sesión)
Route::middleware('guest')->get('login', [AuthController::class, 'showLoginForm'])->name('login');
Route::middleware(['guest', 'throttle:5,1'])->post('login', [AuthController::class, 'login']);
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

// Rutas protegidas
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('home');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/data', [DashboardController::class, 'data'])->name('dashboard.data');

    // ------------------------------------------------------------
    // Inteligencia Artificial local, OCR y anomalias
    // ------------------------------------------------------------
    Route::prefix('ai')->name('ai.')->middleware('permission:view,dashboard')->group(function () {
        Route::get('/asistente',            [AiAssistantController::class, 'index'])->name('assistant');
        Route::post('/asistente/chat',      [AiAssistantController::class, 'chat'])->name('chat');
        Route::post('/asistente/action',    [AiAssistantController::class, 'proposeAction'])->name('assistant.action');
        Route::get('/alertas',              [AiAlertaController::class, 'index'])->name('alertas.index');
        Route::post('/alertas/analizar',    [AiAlertaController::class, 'analizar'])->name('alertas.analizar');
        Route::post('/alertas/{alerta}/leer',[AiAlertaController::class, 'marcar'])->name('alertas.marcar');
        Route::post('/alertas/{alerta}/arreglar',[AiAlertaController::class, 'aplicar'])->name('alertas.aplicar');
        Route::delete('/alertas/{alerta}',  [AiAlertaController::class, 'destroy'])->name('alertas.destroy');
        Route::get('/sugerencias',           [AiSugerenciaController::class, 'index'])->name('sugerencias.index');
        Route::post('/sugerencias/analizar', [AiSugerenciaController::class, 'analizar'])->name('sugerencias.analizar');
        Route::post('/sugerencias/auto',    [AiSugerenciaController::class, 'auto'])->name('sugerencias.auto');
        Route::post('/sugerencias/aplicar',  [AiSugerenciaController::class, 'aplicar'])->name('sugerencias.aplicar');
        Route::post('/sugerencias/rechazar', [AiSugerenciaController::class, 'rechazar'])->name('sugerencias.rechazar');
        Route::get('/duplicados',             [AiDuplicadoController::class, 'index'])->name('duplicados.index');
        Route::post('/duplicados/analizar',   [AiDuplicadoController::class, 'analizar'])->name('duplicados.analizar');
        Route::post('/duplicados/fusionar',   [AiDuplicadoController::class, 'fusionar'])->name('duplicados.fusionar');
        Route::post('/duplicados/rechazar',   [AiDuplicadoController::class, 'rechazar'])->name('duplicados.rechazar');
        Route::get('/importar',            [AiImportController::class, 'index'])->name('importar');
        Route::post('/importar/preview',   [AiImportController::class, 'preview'])->name('importar.preview');
        Route::post('/importar/confirmar', [AiImportController::class, 'confirmar'])->name('importar.confirmar');
    });

    Route::get('/firmas', [FirmaController::class, 'index'])->name('firmas.index');
    Route::post('/firmas/{id}', [FirmaController::class, 'update'])->name('firmas.update');

    // Inteligencia Comercial
    // ------------------------------------------------------------
    Route::prefix('intelligence')->name('intelligence.')->middleware('permission:view,dashboard')->group(function () {
        Route::get('/',                 [IntelligenceController::class, 'dashboard'])->name('dashboard');
        Route::get('/kpis',             [IntelligenceController::class, 'kpis'])->name('kpis');
        Route::get('/overview',         [IntelligenceController::class, 'overview'])->name('overview');
        Route::get('/demand-forecast',  [IntelligenceController::class, 'demandForecast'])->name('demand');
        Route::get('/price-forecast',   [IntelligenceController::class, 'priceForecast'])->name('price');
        Route::get('/cross-sell',       [IntelligenceController::class, 'crossSell'])->name('cross');
        Route::get('/trends',           [IntelligenceController::class, 'trends'])->name('trends');
        Route::post('/refresh',         [IntelligenceController::class, 'refresh'])->name('refresh');
    });

    // Perfil de Usuario
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'index'])->name('index');
        Route::get('/edit', [ProfileController::class, 'edit'])->name('edit');
        Route::put('/update', [ProfileController::class, 'update'])->name('update');
        Route::get('/show', [ProfileController::class, 'show'])->name('show');
    });

    // Rutas de administración de permisos (solo Informática)
    Route::middleware(['auth', 'informatica'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/permissions', [PermissionController::class, 'index'])->name('permissions.index');
        Route::post('/permissions', [PermissionController::class, 'update'])->name('permissions.update.all');
        Route::post('/permissions/copy', [PermissionController::class, 'copyFromArea'])->name('permissions.copy');
        Route::delete('/permissions/reset/{areaId}', [PermissionController::class, 'resetArea'])->name('permissions.reset');
        Route::get('/permissions/{area}', [PermissionController::class, 'getAreaPermissions'])->name('permissions.get');
        Route::put('/permissions/{area}', [PermissionController::class, 'update'])->name('permissions.update');
    });

    // ------------------------------------------------------------
    // Asignaciones
    Route::prefix('asignaciones')->name('asignaciones.')->middleware('permission:view,asignaciones')->group(function () {
        Route::get('/', [AsignacionController::class, 'index'])->name('index');
        Route::get('/create', [AsignacionController::class, 'create'])->name('create');
        Route::post('/', [AsignacionController::class, 'store'])->name('store');
        Route::get('/{cb}/{lc}/{ff}/{anio}', [AsignacionController::class, 'show'])->name('show');
        Route::get('/{cb}/{lc}/{ff}/{anio}/edit', [AsignacionController::class, 'edit'])->name('edit');
        Route::put('/{cb}/{lc}/{ff}/{anio}', [AsignacionController::class, 'update'])->name('update');
        Route::delete('/{cb}/{lc}/{ff}/{anio}', [AsignacionController::class, 'destroy'])->name('destroy');
        Route::delete('/destroy-multiple', [AsignacionController::class, 'destroyMultiple'])->name('destroy.multiple');

        // Rutas para exportación
        Route::get('/export/excel', [AsignacionController::class, 'exportExcel'])->name('export.excel');
        Route::get('/export/pdf', [AsignacionController::class, 'exportPdf'])->name('export.pdf');
        Route::get('/print', [AsignacionController::class, 'print'])->name('print');
    });

    // ------------------------------------------------------------
    // Solicitudes
    Route::prefix('solicitudes')->name('solicitudes.')->middleware('permission:view,solicitudes')->group(function () {
        Route::get('/', [SolicitudController::class, 'index'])->name('index');
        Route::get('/create', [SolicitudController::class, 'create'])->name('create');
        Route::post('/', [SolicitudController::class, 'store'])->name('store');

        // RUTAS DE EXPORTACIÓN - DEBEN IR ANTES DE LAS RUTAS CON PARÁMETROS {id}
        Route::get('/export/excel', [SolicitudController::class, 'exportExcel'])->name('export.excel');
        Route::get('/export/pdf', [SolicitudController::class, 'exportPdf'])->name('export.pdf');
        Route::get('/print', [SolicitudController::class, 'print'])->name('print');
        Route::delete('/destroy-multiple', [SolicitudController::class, 'destroyMultiple'])->name('destroy.multiple');

        // RUTAS PARA AJAX (SIN PARÁMETROS) - DEBEN IR ANTES DE LAS RUTAS CON {id}
        Route::get('/clientes', [SolicitudController::class, 'getClientes'])->name('clientes');
        Route::get('/next-number', [SolicitudController::class, 'getNextNoSolicitud'])->name('next-number');

        // RUTAS CON PARÁMETROS - DEBEN IR DESPUÉS DE LAS RUTAS FIJAS
        Route::get('/{id}', [SolicitudController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [SolicitudController::class, 'edit'])->name('edit');
        Route::put('/{id}', [SolicitudController::class, 'update'])->name('update');
        Route::delete('/{id}', [SolicitudController::class, 'destroy'])->name('destroy');
    });

    // Descripción de Solicitudes - RUTAS CORREGIDAS
    Route::prefix('descripcion-solicitud')->name('descripcion-solicitud.')->middleware('permission:view,solicitudes')->group(function () {
        Route::get('/', [DescripcionSolicitudController::class, 'index'])->name('index');
        Route::get('/create', [DescripcionSolicitudController::class, 'create'])->name('create');
        Route::post('/', [DescripcionSolicitudController::class, 'store'])->name('store');

        // RUTAS DE EXPORTACIÓN - GET (ANTES DE LAS RUTAS CON PARÁMETROS)
        Route::get('/export/excel', [DescripcionSolicitudController::class, 'exportExcel'])->name('export.excel');
        Route::get('/export/pdf', [DescripcionSolicitudController::class, 'exportPdf'])->name('export.pdf');
        Route::get('/print', [DescripcionSolicitudController::class, 'print'])->name('print');
        Route::delete('/destroy-multiple', [DescripcionSolicitudController::class, 'destroyMultiple'])->name('destroy.multiple');

        // RUTAS CON PARÁMETROS
        Route::get('/{id}', [DescripcionSolicitudController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [DescripcionSolicitudController::class, 'edit'])->name('edit');
        Route::put('/{id}', [DescripcionSolicitudController::class, 'update'])->name('update');
        Route::delete('/{id}', [DescripcionSolicitudController::class, 'destroy'])->name('destroy');
    });

    // Asignaciones por Solicitud - RUTAS CORREGIDAS
    Route::prefix('asigporsolic')->name('asigporsolic.')->middleware('permission:view,solicitudes')->group(function () {
        Route::get('/', [AsigPorSolicController::class, 'index'])->name('index');
        Route::get('/create', [AsigPorSolicController::class, 'create'])->name('create');
        Route::post('/', [AsigPorSolicController::class, 'store'])->name('store');

        // RUTAS DE EXPORTACIÓN
        Route::get('/export/excel', [AsigPorSolicController::class, 'exportExcel'])->name('export.excel');
        Route::get('/export/pdf', [AsigPorSolicController::class, 'exportPdf'])->name('export.pdf');
        Route::get('/print', [AsigPorSolicController::class, 'print'])->name('print');
        Route::delete('/destroy-multiple', [AsigPorSolicController::class, 'destroyMultiple'])->name('destroy.multiple');

        // RUTAS CON PARÁMETROS
        Route::get('/{id}', [AsigPorSolicController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [AsigPorSolicController::class, 'edit'])->name('edit');
        Route::put('/{id}', [AsigPorSolicController::class, 'update'])->name('update');
        Route::delete('/{id}', [AsigPorSolicController::class, 'destroy'])->name('destroy');
    });

    // Solicitudes Proveedores - RUTAS CORREGIDAS
    Route::prefix('solicitudes-proveedores')->name('solicitudes-proveedores.')->middleware('permission:view,solicitudes')->group(function () {
        Route::get('/', [SolicitudProveedorController::class, 'index'])->name('index');
        Route::get('/create', [SolicitudProveedorController::class, 'create'])->name('create');
        Route::post('/', [SolicitudProveedorController::class, 'store'])->name('store');

        // RUTAS DE EXPORTACIÓN
        Route::get('/export/excel', [SolicitudProveedorController::class, 'exportExcel'])->name('export.excel');
        Route::get('/export/pdf', [SolicitudProveedorController::class, 'exportPdf'])->name('export.pdf');
        Route::get('/print', [SolicitudProveedorController::class, 'print'])->name('print');
        Route::delete('/destroy-multiple', [SolicitudProveedorController::class, 'destroyMultiple'])->name('destroy.multiple');

        // RUTAS CON PARÁMETROS
        Route::get('/{id}', [SolicitudProveedorController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [SolicitudProveedorController::class, 'edit'])->name('edit');
        Route::put('/{id}', [SolicitudProveedorController::class, 'update'])->name('update');
        Route::delete('/{id}', [SolicitudProveedorController::class, 'destroy'])->name('destroy');
    });

    // ------------------------------------------------------------
    // Contratos - RUTAS CORREGIDAS
    Route::prefix('contratos')->name('contratos.')->middleware('permission:view,contratos')->group(function () {
        Route::get('/', [ContratoController::class, 'index'])->name('index');
        Route::get('/create', [ContratoController::class, 'create'])->name('create');
        Route::post('/', [ContratoController::class, 'store'])->name('store');

        // RUTAS DE EXPORTACIÓN
        Route::get('/export/excel', [ContratoController::class, 'exportExcel'])->name('export.excel');
        Route::get('/export/pdf', [ContratoController::class, 'exportPdf'])->name('export.pdf');
        Route::get('/print', [ContratoController::class, 'print'])->name('print');
        Route::delete('/destroy-multiple', [ContratoController::class, 'destroyMultiple'])->name('destroy.multiple');

        // RUTAS CON PARÁMETROS
        Route::get('/{id}', [ContratoController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [ContratoController::class, 'edit'])->name('edit');
        Route::put('/{id}', [ContratoController::class, 'update'])->name('update');
        Route::delete('/{id}', [ContratoController::class, 'destroy'])->name('destroy');
    });

    // Descripción de Contratos - RUTAS CORREGIDAS
    Route::prefix('descripcion-contrato')->name('descripcion-contrato.')->middleware('permission:view,contratos')->group(function () {
        Route::get('/', [DescripcionContratoController::class, 'index'])->name('index');
        Route::get('/create', [DescripcionContratoController::class, 'create'])->name('create');
        Route::post('/', [DescripcionContratoController::class, 'store'])->name('store');

        // RUTAS DE EXPORTACIÓN
        Route::get('/export/excel', [DescripcionContratoController::class, 'exportExcel'])->name('export.excel');
        Route::get('/export/pdf', [DescripcionContratoController::class, 'exportPdf'])->name('export.pdf');
        Route::get('/print', [DescripcionContratoController::class, 'print'])->name('print');
        Route::delete('/destroy-multiple', [DescripcionContratoController::class, 'destroyMultiple'])->name('destroy.multiple');

        // RUTAS CON PARÁMETROS
        Route::get('/{id}', [DescripcionContratoController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [DescripcionContratoController::class, 'edit'])->name('edit');
        Route::put('/{id}', [DescripcionContratoController::class, 'update'])->name('update');
        Route::delete('/{id}', [DescripcionContratoController::class, 'destroy'])->name('destroy');
    });

    // Contratos Suministro - RUTAS CORREGIDAS
    Route::prefix('contratos-suministro')->name('contratos-suministro.')->middleware('permission:view,contratos')->group(function () {
        Route::get('/', [ContratoSuministroController::class, 'index'])->name('index');
        Route::get('/create', [ContratoSuministroController::class, 'create'])->name('create');
        Route::post('/', [ContratoSuministroController::class, 'store'])->name('store');

        // RUTAS DE EXPORTACIÓN
        Route::get('/export/excel', [ContratoSuministroController::class, 'exportExcel'])->name('export.excel');
        Route::get('/export/pdf', [ContratoSuministroController::class, 'exportPdf'])->name('export.pdf');
        Route::get('/print', [ContratoSuministroController::class, 'print'])->name('print');
        Route::delete('/destroy-multiple', [ContratoSuministroController::class, 'destroyMultiple'])->name('destroy.multiple');

        // RUTAS CON PARÁMETROS
        Route::get('/{id}', [ContratoSuministroController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [ContratoSuministroController::class, 'edit'])->name('edit');
        Route::put('/{id}', [ContratoSuministroController::class, 'update'])->name('update');
        Route::delete('/{id}', [ContratoSuministroController::class, 'destroy'])->name('destroy');
    });

    // Datos SOE - RUTAS CORREGIDAS
    Route::prefix('datos-soe')->name('datos-soe.')->middleware('permission:view,contratos')->group(function () {
        Route::get('/', [DatosSOEController::class, 'index'])->name('index');
        Route::get('/create', [DatosSOEController::class, 'create'])->name('create');
        Route::post('/', [DatosSOEController::class, 'store'])->name('store');

        // RUTAS DE EXPORTACIÓN
        Route::get('/export/excel', [DatosSOEController::class, 'exportExcel'])->name('export.excel');
        Route::get('/export/pdf', [DatosSOEController::class, 'exportPdf'])->name('export.pdf');
        Route::get('/print', [DatosSOEController::class, 'print'])->name('print');
        Route::delete('/destroy-multiple', [DatosSOEController::class, 'destroyMultiple'])->name('destroy.multiple');

        // RUTAS CON PARÁMETROS
        Route::get('/{id}', [DatosSOEController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [DatosSOEController::class, 'edit'])->name('edit');
        Route::put('/{id}', [DatosSOEController::class, 'update'])->name('update');
        Route::delete('/{id}', [DatosSOEController::class, 'destroy'])->name('destroy');
    });

    // Datos CC - RUTAS CORREGIDAS
    Route::prefix('datos-cc')->name('datos-cc.')->middleware('permission:view,contratos')->group(function () {
        Route::get('/', [DatosCCController::class, 'index'])->name('index');
        Route::get('/create', [DatosCCController::class, 'create'])->name('create');
        Route::post('/', [DatosCCController::class, 'store'])->name('store');

        // RUTAS DE EXPORTACIÓN
        Route::get('/export/excel', [DatosCCController::class, 'exportExcel'])->name('export.excel');
        Route::get('/export/pdf', [DatosCCController::class, 'exportPdf'])->name('export.pdf');
        Route::get('/print', [DatosCCController::class, 'print'])->name('print');
        Route::delete('/destroy-multiple', [DatosCCController::class, 'destroyMultiple'])->name('destroy.multiple');

        // RUTAS CON PARÁMETROS
        Route::get('/{id}', [DatosCCController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [DatosCCController::class, 'edit'])->name('edit');
        Route::put('/{id}', [DatosCCController::class, 'update'])->name('update');
        Route::delete('/{id}', [DatosCCController::class, 'destroy'])->name('destroy');
    });

    // Datos Contrato Suministro - RUTAS CORREGIDAS
    Route::prefix('datos-ctto-suministro')->name('datos-ctto-suministro.')->middleware('permission:view,contratos')->group(function () {
        Route::get('/', [DatosCttoSuministroController::class, 'index'])->name('index');
        Route::get('/create', [DatosCttoSuministroController::class, 'create'])->name('create');
        Route::post('/', [DatosCttoSuministroController::class, 'store'])->name('store');

        // RUTAS DE EXPORTACIÓN
        Route::get('/export/excel', [DatosCttoSuministroController::class, 'exportExcel'])->name('export.excel');
        Route::get('/export/pdf', [DatosCttoSuministroController::class, 'exportPdf'])->name('export.pdf');
        Route::get('/print', [DatosCttoSuministroController::class, 'print'])->name('print');
        Route::delete('/destroy-multiple', [DatosCttoSuministroController::class, 'destroyMultiple'])->name('destroy.multiple');

        // RUTAS CON PARÁMETROS
        Route::get('/{id}', [DatosCttoSuministroController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [DatosCttoSuministroController::class, 'edit'])->name('edit');
        Route::put('/{id}', [DatosCttoSuministroController::class, 'update'])->name('update');
        Route::delete('/{id}', [DatosCttoSuministroController::class, 'destroy'])->name('destroy');
    });

    // Ctto CVI vs Ctto Sum - RUTAS CORREGIDAS
    Route::prefix('ctto-cvi-ctto-sum')->name('ctto-cvi-ctto-sum.')->middleware('permission:view,contratos')->group(function () {
        Route::get('/', [CttoCVICttoSumController::class, 'index'])->name('index');
        Route::get('/create', [CttoCVICttoSumController::class, 'create'])->name('create');
        Route::post('/', [CttoCVICttoSumController::class, 'store'])->name('store');

        // RUTAS DE EXPORTACIÓN
        Route::get('/export/excel', [CttoCVICttoSumController::class, 'exportExcel'])->name('export.excel');
        Route::get('/export/pdf', [CttoCVICttoSumController::class, 'exportPdf'])->name('export.pdf');
        Route::get('/print', [CttoCVICttoSumController::class, 'print'])->name('print');
        Route::delete('/destroy-multiple', [CttoCVICttoSumController::class, 'destroyMultiple'])->name('destroy.multiple');

        // RUTAS CON PARÁMETROS
        Route::get('/{id}', [CttoCVICttoSumController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [CttoCVICttoSumController::class, 'edit'])->name('edit');
        Route::put('/{id}', [CttoCVICttoSumController::class, 'update'])->name('update');
        Route::delete('/{id}', [CttoCVICttoSumController::class, 'destroy'])->name('destroy');
    });

    // Solicitud - Contrato - RUTAS CORREGIDAS
    Route::prefix('sol-ctto')->name('sol-ctto.')->middleware('permission:view,contratos')->group(function () {
        Route::get('/', [SolCttoController::class, 'index'])->name('index');
        Route::get('/create', [SolCttoController::class, 'create'])->name('create');
        Route::post('/', [SolCttoController::class, 'store'])->name('store');

        // RUTAS DE EXPORTACIÓN
        Route::get('/export/excel', [SolCttoController::class, 'exportExcel'])->name('export.excel');
        Route::get('/export/pdf', [SolCttoController::class, 'exportPdf'])->name('export.pdf');
        Route::get('/print', [SolCttoController::class, 'print'])->name('print');
        Route::delete('/destroy-multiple', [SolCttoController::class, 'destroyMultiple'])->name('destroy.multiple');

        // RUTAS CON PARÁMETROS
        Route::get('/{id}', [SolCttoController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [SolCttoController::class, 'edit'])->name('edit');
        Route::put('/{id}', [SolCttoController::class, 'update'])->name('update');
        Route::delete('/{id}', [SolCttoController::class, 'destroy'])->name('destroy');
    });

    // ------------------------------------------------------------
    // Logística
    // ------------------------------------------------------------
    // Embarques - RUTAS CORREGIDAS
    Route::prefix('embarques')->name('embarques.')->middleware('permission:view,operaciones')->group(function () {

        // RUTAS DE EXPORTACIÓN

        // RUTAS CON PARÁMETROS
    });

    // Cargas - RUTAS CORREGIDAS
    Route::prefix('cargas')->name('cargas.')->middleware('permission:view,operaciones')->group(function () {

        // RUTAS DE EXPORTACIÓN

        // RUTAS CON PARÁMETROS
    });

    // Facturación - RUTAS CORREGIDAS
    Route::prefix('facturacion')->name('facturacion.')->middleware('permission:view,operaciones')->group(function () {

        // RUTAS DE EXPORTACIÓN

        // RUTAS CON PARÁMETROS
    });

    // Reclamaciones - RUTAS CORREGIDAS
    Route::prefix('reclamaciones')->name('reclamaciones.')->middleware('permission:view,operaciones')->group(function () {

        // RUTAS DE EXPORTACIÓN

        // RUTAS CON PARÁMETROS
    });

    // ------------------------------------------------------------
    // Proveedores - ORDEN CORREGIDO
    Route::prefix('proveedores')->name('proveedores.')->middleware('permission:view,proveedores')->group(function () {
        Route::get('/', [ProviderController::class, 'index'])->name('index');
        Route::get('/create', [ProviderController::class, 'create'])->name('create');
        Route::post('/', [ProviderController::class, 'store'])->name('store');

        // RUTAS FIJAS SIN PARÁMETROS - DEBEN IR ANTES
        Route::get('/export/excel', [ProviderController::class, 'exportExcel'])->name('export.excel');
        Route::get('/export/pdf', [ProviderController::class, 'exportPdf'])->name('export.pdf');
        Route::get('/print', [ProviderController::class, 'print'])->name('print');

        // <-- nombre corregido para coincidir con la vista (destroyMultiple)
        Route::delete('/destroy-multiple', [ProviderController::class, 'destroyMultiple'])->name('destroyMultiple');

        // RUTAS CON PARÁMETROS - DEBEN IR DESPUÉS
        Route::get('/{id}', [ProviderController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [ProviderController::class, 'edit'])->name('edit');
        Route::put('/{id}', [ProviderController::class, 'update'])->name('update');
        Route::delete('/{id}', [ProviderController::class, 'destroy'])->name('destroy');
    });

    // Datos Bancos Proveedores - RUTAS CORREGIDAS
    Route::prefix('datos-bancos-proveedores')->name('datos-bancos-proveedores.')->middleware('permission:view,proveedores')->group(function () {
        Route::get('/', [DatosBancosProveedorController::class, 'index'])->name('index');
        Route::get('/create', [DatosBancosProveedorController::class, 'create'])->name('create');
        Route::post('/', [DatosBancosProveedorController::class, 'store'])->name('store');

        // RUTAS DE EXPORTACIÓN
        Route::get('/export/excel', [DatosBancosProveedorController::class, 'exportExcel'])->name('export.excel');
        Route::get('/export/pdf', [DatosBancosProveedorController::class, 'exportPdf'])->name('export.pdf');
        Route::get('/print', [DatosBancosProveedorController::class, 'print'])->name('print');
        Route::delete('/destroy-multiple', [DatosBancosProveedorController::class, 'destroyMultiple'])->name('destroy.multiple');

        // RUTAS CON PARÁMETROS
        Route::get('/{id}', [DatosBancosProveedorController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [DatosBancosProveedorController::class, 'edit'])->name('edit');
        Route::put('/{id}', [DatosBancosProveedorController::class, 'update'])->name('update');
        Route::delete('/{id}', [DatosBancosProveedorController::class, 'destroy'])->name('destroy');
    });

    // Datos Personal Extranjero - RUTAS CORREGIDAS
    Route::prefix('datos-personal-extranjero')->name('datos-personal-extranjero.')->middleware('permission:view,proveedores')->group(function () {
        Route::get('/', [DatosPersonalExtranjeroController::class, 'index'])->name('index');
        Route::get('/create', [DatosPersonalExtranjeroController::class, 'create'])->name('create');
        Route::post('/', [DatosPersonalExtranjeroController::class, 'store'])->name('store');

        // RUTAS DE EXPORTACIÓN
        Route::get('/export/excel', [DatosPersonalExtranjeroController::class, 'exportExcel'])->name('export.excel');
        Route::get('/export/pdf', [DatosPersonalExtranjeroController::class, 'exportPdf'])->name('export.pdf');
        Route::get('/print', [DatosPersonalExtranjeroController::class, 'print'])->name('print');
        Route::delete('/destroy-multiple', [DatosPersonalExtranjeroController::class, 'destroyMultiple'])->name('destroy.multiple');

        // RUTAS CON PARÁMETROS
        Route::get('/{id}', [DatosPersonalExtranjeroController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [DatosPersonalExtranjeroController::class, 'edit'])->name('edit');
        Route::put('/{id}', [DatosPersonalExtranjeroController::class, 'update'])->name('update');
        Route::delete('/{id}', [DatosPersonalExtranjeroController::class, 'destroy'])->name('destroy');
    });

    // Datos Personal Cubano - RUTAS CORREGIDAS
    Route::prefix('datos-personal-cubano')->name('datos-personal-cubano.')->middleware('permission:view,proveedores')->group(function () {
        Route::get('/', [DatosPersonalCubanoController::class, 'index'])->name('index');
        Route::get('/create', [DatosPersonalCubanoController::class, 'create'])->name('create');
        Route::post('/', [DatosPersonalCubanoController::class, 'store'])->name('store');

        // RUTAS DE EXPORTACIÓN
        Route::get('/export/excel', [DatosPersonalCubanoController::class, 'exportExcel'])->name('export.excel');
        Route::get('/export/pdf', [DatosPersonalCubanoController::class, 'exportPdf'])->name('export.pdf');
        Route::get('/print', [DatosPersonalCubanoController::class, 'print'])->name('print');
        Route::delete('/destroy-multiple', [DatosPersonalCubanoController::class, 'destroyMultiple'])->name('destroy.multiple');

        // RUTAS CON PARÁMETROS
        Route::get('/{id}', [DatosPersonalCubanoController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [DatosPersonalCubanoController::class, 'edit'])->name('edit');
        Route::put('/{id}', [DatosPersonalCubanoController::class, 'update'])->name('update');
        Route::delete('/{id}', [DatosPersonalCubanoController::class, 'destroy'])->name('destroy');
    });

    // Proveedor Marcas - RUTAS CORREGIDAS
    Route::prefix('proveedor-marcas')->name('proveedor-marcas.')->middleware('permission:view,proveedores')->group(function () {
        Route::get('/', [ProveedorMarcaController::class, 'index'])->name('index');
        Route::get('/create', [ProveedorMarcaController::class, 'create'])->name('create');
        Route::post('/', [ProveedorMarcaController::class, 'store'])->name('store');

        // RUTAS DE EXPORTACIÓN
        Route::get('/export/excel', [ProveedorMarcaController::class, 'exportExcel'])->name('export.excel');
        Route::get('/export/pdf', [ProveedorMarcaController::class, 'exportPdf'])->name('export.pdf');
        Route::get('/print', [ProveedorMarcaController::class, 'print'])->name('print');
        Route::delete('/destroy-multiple', [ProveedorMarcaController::class, 'destroyMultiple'])->name('destroy.multiple');

        // RUTAS CON PARÁMETROS
        Route::get('/{id}', [ProveedorMarcaController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [ProveedorMarcaController::class, 'edit'])->name('edit');
        Route::put('/{id}', [ProveedorMarcaController::class, 'update'])->name('update');
        Route::delete('/{id}', [ProveedorMarcaController::class, 'destroy'])->name('destroy');
    });

    // Proveedor Empresa Importadora - RUTAS CORREGIDAS
    Route::prefix('proveedor-emp-imp')->name('proveedor-emp-imp.')->middleware('permission:view,proveedores')->group(function () {
        Route::get('/', [ProveedorEmpImpController::class, 'index'])->name('index');
        Route::get('/create', [ProveedorEmpImpController::class, 'create'])->name('create');
        Route::post('/', [ProveedorEmpImpController::class, 'store'])->name('store');

        // RUTAS DE EXPORTACIÓN
        Route::get('/export/excel', [ProveedorEmpImpController::class, 'exportExcel'])->name('export.excel');
        Route::get('/export/pdf', [ProveedorEmpImpController::class, 'exportPdf'])->name('export.pdf');
        Route::get('/print', [ProveedorEmpImpController::class, 'print'])->name('print');
        Route::delete('/destroy-multiple', [ProveedorEmpImpController::class, 'destroyMultiple'])->name('destroy.multiple');

        // RUTAS CON PARÁMETROS
        Route::get('/{id}', [ProveedorEmpImpController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [ProveedorEmpImpController::class, 'edit'])->name('edit');
        Route::put('/{id}', [ProveedorEmpImpController::class, 'update'])->name('update');
        Route::delete('/{id}', [ProveedorEmpImpController::class, 'destroy'])->name('destroy');
    });

    // Proveedor Salir Mercado - RUTAS CORREGIDAS
    Route::prefix('proveedor-salir-mercado')->name('proveedor-salir-mercado.')->middleware('permission:view,proveedores')->group(function () {
        Route::get('/', [ProveedorSalirMercadoController::class, 'index'])->name('index');
        Route::get('/create', [ProveedorSalirMercadoController::class, 'create'])->name('create');
        Route::post('/', [ProveedorSalirMercadoController::class, 'store'])->name('store');

        // RUTAS DE EXPORTACIÓN
        Route::get('/export/excel', [ProveedorSalirMercadoController::class, 'exportExcel'])->name('export.excel');
        Route::get('/export/pdf', [ProveedorSalirMercadoController::class, 'exportPdf'])->name('export.pdf');
        Route::get('/print', [ProveedorSalirMercadoController::class, 'print'])->name('print');
        Route::delete('/destroy-multiple', [ProveedorSalirMercadoController::class, 'destroyMultiple'])->name('destroy.multiple');

        // RUTAS CON PARÁMETROS
        Route::get('/{id}', [ProveedorSalirMercadoController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [ProveedorSalirMercadoController::class, 'edit'])->name('edit');
        Route::put('/{id}', [ProveedorSalirMercadoController::class, 'update'])->name('update');
        Route::delete('/{id}', [ProveedorSalirMercadoController::class, 'destroy'])->name('destroy');
    });

    // Proveedor DITEC - RUTAS CORREGIDAS
    Route::prefix('proveedor-ditec')->name('proveedor-ditec.')->middleware('permission:view,proveedores')->group(function () {
        Route::get('/', [ProveedorDITECController::class, 'index'])->name('index');
        Route::get('/create', [ProveedorDITECController::class, 'create'])->name('create');
        Route::post('/', [ProveedorDITECController::class, 'store'])->name('store');

        // RUTAS DE EXPORTACIÓN
        Route::get('/export/excel', [ProveedorDITECController::class, 'exportExcel'])->name('export.excel');
        Route::get('/export/pdf', [ProveedorDITECController::class, 'exportPdf'])->name('export.pdf');
        Route::get('/print', [ProveedorDITECController::class, 'print'])->name('print');
        Route::delete('/destroy-multiple', [ProveedorDITECController::class, 'destroyMultiple'])->name('destroy.multiple');

        // RUTAS CON PARÁMETROS
        Route::get('/{id}', [ProveedorDITECController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [ProveedorDITECController::class, 'edit'])->name('edit');
        Route::put('/{id}', [ProveedorDITECController::class, 'update'])->name('update');
        Route::delete('/{id}', [ProveedorDITECController::class, 'destroy'])->name('destroy');
    });

    // Tipo Producto Proveedor - RUTAS CORREGIDAS
    Route::prefix('tipo-producto-proveedor')->name('tipo-producto-proveedor.')->middleware('permission:view,proveedores')->group(function () {
        Route::get('/', [TipoProductoProveedorController::class, 'index'])->name('index');
        Route::get('/create', [TipoProductoProveedorController::class, 'create'])->name('create');
        Route::post('/', [TipoProductoProveedorController::class, 'store'])->name('store');

        // RUTAS DE EXPORTACIÓN
        Route::get('/export/excel', [TipoProductoProveedorController::class, 'exportExcel'])->name('export.excel');
        Route::get('/export/pdf', [TipoProductoProveedorController::class, 'exportPdf'])->name('export.pdf');
        Route::get('/print', [TipoProductoProveedorController::class, 'print'])->name('print');
        Route::delete('/destroy-multiple', [TipoProductoProveedorController::class, 'destroyMultiple'])->name('destroy.multiple');

        // RUTAS CON PARÁMETROS (ESTAS RUTAS SON ESPECIALES CON DOS PARÁMETROS)
        Route::get('/{idTipoProducto}/{idProveedor}', [TipoProductoProveedorController::class, 'show'])->name('show');
        Route::get('/{idTipoProducto}/{idProveedor}/edit', [TipoProductoProveedorController::class, 'edit'])->name('edit');
        Route::put('/{idTipoProducto}/{idProveedor}', [TipoProductoProveedorController::class, 'update'])->name('update');
        Route::delete('/{idTipoProducto}/{idProveedor}', [TipoProductoProveedorController::class, 'destroy'])->name('destroy');
    });

    // Países por Proveedor - RUTAS CORREGIDAS
    Route::prefix('paises-proveedor')->name('paises-proveedor.')->middleware('permission:view,proveedores')->group(function () {
        Route::get('/', [PaisesProveedorController::class, 'index'])->name('index');
        Route::get('/create', [PaisesProveedorController::class, 'create'])->name('create');
        Route::post('/', [PaisesProveedorController::class, 'store'])->name('store');

        // RUTAS DE EXPORTACIÓN
        Route::get('/export/excel', [PaisesProveedorController::class, 'exportExcel'])->name('export.excel');
        Route::get('/export/pdf', [PaisesProveedorController::class, 'exportPdf'])->name('export.pdf');
        Route::get('/print', [PaisesProveedorController::class, 'print'])->name('print');
        Route::delete('/destroy-multiple', [PaisesProveedorController::class, 'destroyMultiple'])->name('destroy.multiple');

        // RUTAS CON PARÁMETROS
        Route::get('/{id}', [PaisesProveedorController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [PaisesProveedorController::class, 'edit'])->name('edit');
        Route::put('/{id}', [PaisesProveedorController::class, 'update'])->name('update');
        Route::delete('/{id}', [PaisesProveedorController::class, 'destroy'])->name('destroy');
    });

    // Documentos por Proveedor - RUTAS CORREGIDAS
    Route::prefix('documentos-proveedor')->name('documentos-proveedor.')->middleware('permission:view,proveedores')->group(function () {
        Route::get('/', [DocPorProveedorController::class, 'index'])->name('index');
        Route::get('/create', [DocPorProveedorController::class, 'create'])->name('create');
        Route::post('/', [DocPorProveedorController::class, 'store'])->name('store');

        // RUTAS DE EXPORTACIÓN
        Route::get('/export/excel', [DocPorProveedorController::class, 'exportExcel'])->name('export.excel');
        Route::get('/export/pdf', [DocPorProveedorController::class, 'exportPdf'])->name('export.pdf');
        Route::get('/print', [DocPorProveedorController::class, 'print'])->name('print');
        Route::delete('/destroy-multiple', [DocPorProveedorController::class, 'destroyMultiple'])->name('destroy.multiple');

        // RUTAS CON PARÁMETROS (DOS PARÁMETROS)
        Route::get('/{idProveedor}/{idDocumento}', [DocPorProveedorController::class, 'show'])->name('show');
        Route::get('/{idProveedor}/{idDocumento}/edit', [DocPorProveedorController::class, 'edit'])->name('edit');
        Route::put('/{idProveedor}/{idDocumento}', [DocPorProveedorController::class, 'update'])->name('update');
        Route::delete('/{idProveedor}/{idDocumento}', [DocPorProveedorController::class, 'destroy'])->name('destroy');
    });

    // ------------------------------------------------------------
    // DITEC - RUTAS CORREGIDAS
    Route::prefix('ditec')->name('ditec.')->middleware('permission:view,ditec')->group(function () {
        Route::get('/', [DITECController::class, 'index'])->name('index');
        Route::get('/create', [DITECController::class, 'create'])->name('create');
        Route::post('/', [DITECController::class, 'store'])->name('store');

        // RUTAS DE EXPORTACIÓN
        Route::get('/export/excel', [DITECController::class, 'exportExcel'])->name('export.excel');
        Route::get('/export/pdf', [DITECController::class, 'exportPdf'])->name('export.pdf');
        Route::get('/print', [DITECController::class, 'print'])->name('print');
        Route::delete('/destroy-multiple', [DITECController::class, 'destroyMultiple'])->name('destroy.multiple');

        // RUTAS CON PARÁMETROS
        Route::get('/{id}', [DITECController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [DITECController::class, 'edit'])->name('edit');
        Route::put('/{id}', [DITECController::class, 'update'])->name('update');
        Route::delete('/{id}', [DITECController::class, 'destroy'])->name('destroy');
    });

    // ------------------------------------------------------------
    // Clientes Estatales
    // ------------------------------------------------------------
    Route::prefix('clientes-estatales')->name('clientes-estatales.')->middleware('permission:view,organizacion')->group(function () {
        Route::get('/', [ClienteEstatalController::class, 'index'])->name('index');
        Route::get('/create', [ClienteEstatalController::class, 'create'])->name('create');
        Route::post('/', [ClienteEstatalController::class, 'store'])->name('store');

        // RUTAS FIJAS (SIN {id}) — DEBEN IR ANTES DE /{id}
        Route::get('/export/excel', [ClienteEstatalController::class, 'exportExcel'])->name('export.excel');
        Route::get('/export/pdf', [ClienteEstatalController::class, 'exportPdf'])->name('export.pdf');
        Route::get('/print', [ClienteEstatalController::class, 'print'])->name('print');
        Route::delete('/destroy-multiple', [ClienteEstatalController::class, 'destroyMultiple'])->name('destroy.multiple');

        // RUTAS CON PARÁMETROS — DEBEN IR AL FINAL
        Route::get('/{id}', [ClienteEstatalController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [ClienteEstatalController::class, 'edit'])->name('edit');
        Route::put('/{id}', [ClienteEstatalController::class, 'update'])->name('update');
        Route::delete('/{id}', [ClienteEstatalController::class, 'destroy'])->name('destroy');
    });

    // ------------------------------------------------------------
    // Clientes FGNE
    // ------------------------------------------------------------
    Route::prefix('clientes-fgne')->name('clientes-fgne.')->middleware('permission:view,organizacion')->group(function () {
        Route::get('/', [ClienteFgneController::class, 'index'])->name('index');
        Route::get('/create', [ClienteFgneController::class, 'create'])->name('create');
        Route::post('/', [ClienteFgneController::class, 'store'])->name('store');

        Route::get('/export/excel', [ClienteFgneController::class, 'exportExcel'])->name('export.excel');
        Route::get('/export/pdf', [ClienteFgneController::class, 'exportPdf'])->name('export.pdf');
        Route::get('/print', [ClienteFgneController::class, 'print'])->name('print');
        Route::delete('/destroy-multiple', [ClienteFgneController::class, 'destroyMultiple'])->name('destroy.multiple');

        Route::get('/{id}', [ClienteFgneController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [ClienteFgneController::class, 'edit'])->name('edit');
        Route::put('/{id}', [ClienteFgneController::class, 'update'])->name('update');
        Route::delete('/{id}', [ClienteFgneController::class, 'destroy'])->name('destroy');
    });

    // ------------------------------------------------------------
    // Pagos (Finanzas) - RUTAS CORREGIDAS
    Route::prefix('pagos')->name('pagos.')->middleware('permission:view,finanzas')->group(function () {
        Route::get('/', [PagoClienteController::class, 'index'])->name('index');
        Route::get('/create', [PagoClienteController::class, 'create'])->name('create');
        Route::post('/', [PagoClienteController::class, 'store'])->name('store');

        // RUTAS DE EXPORTACIÓN
        Route::get('/export/excel', [PagoClienteController::class, 'exportExcel'])->name('export.excel');
        Route::get('/export/pdf', [PagoClienteController::class, 'exportPdf'])->name('export.pdf');
        Route::get('/print', [PagoClienteController::class, 'print'])->name('print');
        Route::delete('/destroy-multiple', [PagoClienteController::class, 'destroyMultiple'])->name('destroy.multiple');

        // RUTAS CON PARÁMETROS
        Route::get('/{id}', [PagoClienteController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [PagoClienteController::class, 'edit'])->name('edit');
        Route::put('/{id}', [PagoClienteController::class, 'update'])->name('update');
        Route::delete('/{id}', [PagoClienteController::class, 'destroy'])->name('destroy');
    });

    // ------------------------------------------------------------
    // Operaciones (Salidas al Mercado) - RUTAS CORREGIDAS
    Route::prefix('operaciones')->name('operaciones.')->middleware('permission:view,operaciones')->group(function () {
        Route::get('/', [SalidaMercadoController::class, 'index'])->name('index');
        Route::get('/create', [SalidaMercadoController::class, 'create'])->name('create');
        Route::post('/', [SalidaMercadoController::class, 'store'])->name('store');

        // RUTAS DE EXPORTACIÓN
        Route::get('/export/excel', [SalidaMercadoController::class, 'exportExcel'])->name('export.excel');
        Route::get('/export/pdf', [SalidaMercadoController::class, 'exportPdf'])->name('export.pdf');
        Route::get('/print', [SalidaMercadoController::class, 'print'])->name('print');
        Route::delete('/destroy-multiple', [SalidaMercadoController::class, 'destroyMultiple'])->name('destroy.multiple');

        // RUTAS CON PARÁMETROS
        Route::get('/{id}', [SalidaMercadoController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [SalidaMercadoController::class, 'edit'])->name('edit');
        Route::put('/{id}', [SalidaMercadoController::class, 'update'])->name('update');
        Route::delete('/{id}', [SalidaMercadoController::class, 'destroy'])->name('destroy');
    });

    // ------------------------------------------------------------
    // Control de Usuarios - RUTAS CORREGIDAS
    Route::prefix('control-usuarios')->name('control-usuarios.')->middleware('permission:view,usuarios')->group(function () {
        Route::get('/', [ControlUsuarioController::class, 'index'])->name('index');
        Route::get('/create', [ControlUsuarioController::class, 'create'])->name('create');
        Route::post('/', [ControlUsuarioController::class, 'store'])->name('store');

        // RUTAS DE EXPORTACIÓN
        Route::get('/export/excel', [ControlUsuarioController::class, 'exportExcel'])->name('export.excel');
        Route::get('/export/pdf', [ControlUsuarioController::class, 'exportPdf'])->name('export.pdf');
        Route::get('/print', [ControlUsuarioController::class, 'print'])->name('print');
        Route::delete('/destroy-multiple', [ControlUsuarioController::class, 'destroyMultiple'])->name('destroy.multiple');

        // RUTAS CON PARÁMETROS
        Route::get('/{id}', [ControlUsuarioController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [ControlUsuarioController::class, 'edit'])->name('edit');
        Route::put('/{id}', [ControlUsuarioController::class, 'update'])->name('update');
        Route::delete('/{id}', [ControlUsuarioController::class, 'destroy'])->name('destroy');
    });

    // ------------------------------------------------------------
    // Nomencladores - TODOS CORREGIDOS
    // ------------------------------------------------------------
    Route::prefix('nomencladores')->name('nomencladores.')->middleware('permission:view,organizacion')->group(function () {

        // Clientes - RUTAS CORREGIDAS
        Route::prefix('clientes')->name('clientes.')->middleware('permission:view,organizacion')->group(function () {
            Route::get('/', [ClienteController::class, 'index'])->name('index');
            Route::get('/create', [ClienteController::class, 'create'])->name('create');
            Route::post('/', [ClienteController::class, 'store'])->name('store');

            Route::get('/export/excel', [ClienteController::class, 'exportExcel'])->name('export.excel');
            Route::get('/export/pdf', [ClienteController::class, 'exportPdf'])->name('export.pdf');
            Route::get('/print', [ClienteController::class, 'print'])->name('print');
            Route::delete('/destroy-multiple', [ClienteController::class, 'destroyMultiple'])->name('destroy.multiple');

            Route::get('/{id}', [ClienteController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [ClienteController::class, 'edit'])->name('edit');
            Route::put('/{id}', [ClienteController::class, 'update'])->name('update');
            Route::delete('/{id}', [ClienteController::class, 'destroy'])->name('destroy');
        });

        // Ministerios - RUTAS CORREGIDAS
        Route::prefix('ministries')->name('ministries.')->middleware('permission:view,organizacion')->group(function () {
            Route::get('/', [MinisterioController::class, 'index'])->name('index');
            Route::get('/create', [MinisterioController::class, 'create'])->name('create');
            Route::post('/', [MinisterioController::class, 'store'])->name('store');

            Route::get('/export/excel', [MinisterioController::class, 'exportExcel'])->name('export.excel');
            Route::get('/export/pdf', [MinisterioController::class, 'exportPdf'])->name('export.pdf');
            Route::get('/print', [MinisterioController::class, 'print'])->name('print');
            Route::delete('/destroy-multiple', [MinisterioController::class, 'destroyMultiple'])->name('destroy.multiple');

            Route::get('/{id}', [MinisterioController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [MinisterioController::class, 'edit'])->name('edit');
            Route::put('/{id}', [MinisterioController::class, 'update'])->name('update');
            Route::delete('/{id}', [MinisterioController::class, 'destroy'])->name('destroy');
        });

        // Empresas Importadoras - RUTAS CORREGIDAS
        Route::prefix('importing-companies')->name('importing-companies.')->middleware('permission:view,organizacion')->group(function () {
            Route::get('/', [EmpresaImportadoraController::class, 'index'])->name('index');
            Route::get('/create', [EmpresaImportadoraController::class, 'create'])->name('create');
            Route::post('/', [EmpresaImportadoraController::class, 'store'])->name('store');

            Route::get('/export/excel', [EmpresaImportadoraController::class, 'exportExcel'])->name('export.excel');
            Route::get('/export/pdf', [EmpresaImportadoraController::class, 'exportPdf'])->name('export.pdf');
            Route::get('/print', [EmpresaImportadoraController::class, 'print'])->name('print');
            Route::delete('/destroy-multiple', [EmpresaImportadoraController::class, 'destroyMultiple'])->name('destroy.multiple');

            Route::get('/{id}', [EmpresaImportadoraController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [EmpresaImportadoraController::class, 'edit'])->name('edit');
            Route::put('/{id}', [EmpresaImportadoraController::class, 'update'])->name('update');
            Route::delete('/{id}', [EmpresaImportadoraController::class, 'destroy'])->name('destroy');
        });

        // Destinos - RUTAS CORREGIDAS
        Route::prefix('destinations')->name('destinations.')->middleware('permission:view,organizacion')->group(function () {
            Route::get('/', [DestinationController::class, 'index'])->name('index');
            Route::get('/create', [DestinationController::class, 'create'])->name('create');
            Route::post('/', [DestinationController::class, 'store'])->name('store');

            Route::get('/export/excel', [DestinationController::class, 'exportExcel'])->name('export.excel');
            Route::get('/export/pdf', [DestinationController::class, 'exportPdf'])->name('export.pdf');
            Route::get('/print', [DestinationController::class, 'print'])->name('print');
            Route::delete('/destroy-multiple', [DestinationController::class, 'destroyMultiple'])->name('destroy.multiple');

            Route::get('/{id}', [DestinationController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [DestinationController::class, 'edit'])->name('edit');
            Route::put('/{id}', [DestinationController::class, 'update'])->name('update');
            Route::delete('/{id}', [DestinationController::class, 'destroy'])->name('destroy');
        });

        // Países - RUTAS CORREGIDAS
        Route::prefix('paises')->name('paises.')->middleware('permission:view,organizacion')->group(function () {
            Route::get('/', [PaisController::class, 'index'])->name('index');
            Route::get('/create', [PaisController::class, 'create'])->name('create');
            Route::post('/', [PaisController::class, 'store'])->name('store');

            Route::get('/export/excel', [PaisController::class, 'exportExcel'])->name('export.excel');
            Route::get('/export/pdf', [PaisController::class, 'exportPdf'])->name('export.pdf');
            Route::get('/print', [PaisController::class, 'print'])->name('print');
            Route::delete('/destroy-multiple', [PaisController::class, 'destroyMultiple'])->name('destroy.multiple');

            Route::get('/{id}', [PaisController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [PaisController::class, 'edit'])->name('edit');
            Route::put('/{id}', [PaisController::class, 'update'])->name('update');
            Route::delete('/{id}', [PaisController::class, 'destroy'])->name('destroy');
        });

        // Bancos - RUTAS CORREGIDAS
        Route::prefix('bancos')->name('bancos.')->middleware('permission:view,organizacion')->group(function () {
            Route::get('/', [BancoController::class, 'index'])->name('index');
            Route::get('/create', [BancoController::class, 'create'])->name('create');
            Route::post('/', [BancoController::class, 'store'])->name('store');

            Route::get('/export/excel', [BancoController::class, 'exportExcel'])->name('export.excel');
            Route::get('/export/pdf', [BancoController::class, 'exportPdf'])->name('export.pdf');
            Route::get('/print', [BancoController::class, 'print'])->name('print');
            Route::delete('/destroy-multiple', [BancoController::class, 'destroyMultiple'])->name('destroy.multiple');

            Route::get('/{id}', [BancoController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [BancoController::class, 'edit'])->name('edit');
            Route::put('/{id}', [BancoController::class, 'update'])->name('update');
            Route::delete('/{id}', [BancoController::class, 'destroy'])->name('destroy');
        });

        // Monedas - RUTAS CORREGIDAS
        Route::prefix('currencies')->name('currencies.')->middleware('permission:view,organizacion')->group(function () {
            Route::get('/', [CurrencyController::class, 'index'])->name('index');
            Route::get('/create', [CurrencyController::class, 'create'])->name('create');
            Route::post('/', [CurrencyController::class, 'store'])->name('store');

            Route::get('/export/excel', [CurrencyController::class, 'exportExcel'])->name('export.excel');
            Route::get('/export/pdf', [CurrencyController::class, 'exportPdf'])->name('export.pdf');
            Route::get('/print', [CurrencyController::class, 'print'])->name('print');
            Route::delete('/destroy-multiple', [CurrencyController::class, 'destroyMultiple'])->name('destroy.multiple');

            Route::get('/{id}', [CurrencyController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [CurrencyController::class, 'edit'])->name('edit');
            Route::put('/{id}', [CurrencyController::class, 'update'])->name('update');
            Route::delete('/{id}', [CurrencyController::class, 'destroy'])->name('destroy');
        });

        // Fuentes de Financiamiento - RUTAS CORREGIDAS
        Route::prefix('financing-sources')->name('financing-sources.')->middleware('permission:view,organizacion')->group(function () {
            Route::get('/', [FinancingSourceController::class, 'index'])->name('index');
            Route::get('/create', [FinancingSourceController::class, 'create'])->name('create');
            Route::post('/', [FinancingSourceController::class, 'store'])->name('store');

            Route::get('/export/excel', [FinancingSourceController::class, 'exportExcel'])->name('export.excel');
            Route::get('/export/pdf', [FinancingSourceController::class, 'exportPdf'])->name('export.pdf');
            Route::get('/print', [FinancingSourceController::class, 'print'])->name('print');
            Route::delete('/destroy-multiple', [FinancingSourceController::class, 'destroyMultiple'])->name('destroy.multiple');

            Route::get('/{id}', [FinancingSourceController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [FinancingSourceController::class, 'edit'])->name('edit');
            Route::put('/{id}', [FinancingSourceController::class, 'update'])->name('update');
            Route::delete('/{id}', [FinancingSourceController::class, 'destroy'])->name('destroy');
        });

        // Líneas de Crédito - ORDEN CORREGIDO
        Route::prefix('credit-lines')->name('credit-lines.')->middleware('permission:view,organizacion')->group(function () {
            Route::get('/', [CreditLineController::class, 'index'])->name('index');
            Route::get('/create', [CreditLineController::class, 'create'])->name('create');
            Route::post('/', [CreditLineController::class, 'store'])->name('store');

            // RUTAS FIJAS SIN PARÁMETROS - DEBEN IR ANTES
            Route::get('/export/excel', [CreditLineController::class, 'exportExcel'])->name('export.excel');
            Route::get('/export/pdf', [CreditLineController::class, 'exportPdf'])->name('export.pdf');
            Route::get('/print', [CreditLineController::class, 'print'])->name('print');
            Route::delete('/destroy-multiple', [CreditLineController::class, 'destroyMultiple'])->name('destroy.multiple');

            // RUTAS CON PARÁMETROS - DEBEN IR DESPUÉS
            Route::get('/{id}', [CreditLineController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [CreditLineController::class, 'edit'])->name('edit');
            Route::put('/{id}', [CreditLineController::class, 'update'])->name('update');
            Route::delete('/{id}', [CreditLineController::class, 'destroy'])->name('destroy');
        });

        // Tipos de Operación - RUTAS CORREGIDAS
        Route::prefix('operation-types')->name('operation-types.')->middleware('permission:view,organizacion')->group(function () {
            Route::get('/', [OperationTypeController::class, 'index'])->name('index');
            Route::get('/create', [OperationTypeController::class, 'create'])->name('create');
            Route::post('/', [OperationTypeController::class, 'store'])->name('store');

            Route::get('/export/excel', [OperationTypeController::class, 'exportExcel'])->name('export.excel');
            Route::get('/export/pdf', [OperationTypeController::class, 'exportPdf'])->name('export.pdf');
            Route::get('/print', [OperationTypeController::class, 'print'])->name('print');
            Route::delete('/destroy-multiple', [OperationTypeController::class, 'destroyMultiple'])->name('destroy.multiple');

            Route::get('/{id}', [OperationTypeController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [OperationTypeController::class, 'edit'])->name('edit');
            Route::put('/{id}', [OperationTypeController::class, 'update'])->name('update');
            Route::delete('/{id}', [OperationTypeController::class, 'destroy'])->name('destroy');
        });

        // Tipos de Carga - RUTAS CORREGIDAS
        Route::prefix('load-types')->name('load-types.')->middleware('permission:view,organizacion')->group(function () {


        });

        // Documentos - RUTAS CORREGIDAS
        Route::prefix('documents')->name('documents.')->middleware('permission:view,organizacion')->group(function () {
            Route::get('/', [DocumentController::class, 'index'])->name('index');
            Route::get('/create', [DocumentController::class, 'create'])->name('create');
            Route::post('/', [DocumentController::class, 'store'])->name('store');

            Route::get('/export/excel', [DocumentController::class, 'exportExcel'])->name('export.excel');
            Route::get('/export/pdf', [DocumentController::class, 'exportPdf'])->name('export.pdf');
            Route::get('/print', [DocumentController::class, 'print'])->name('print');
            Route::delete('/destroy-multiple', [DocumentController::class, 'destroyMultiple'])->name('destroy.multiple');

            Route::get('/{id}', [DocumentController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [DocumentController::class, 'edit'])->name('edit');
            Route::put('/{id}', [DocumentController::class, 'update'])->name('update');
            Route::delete('/{id}', [DocumentController::class, 'destroy'])->name('destroy');
        });

        // Capacidades - RUTAS CORREGIDAS
        Route::prefix('capacities')->name('capacities.')->middleware('permission:view,organizacion')->group(function () {
            Route::get('/', [CapacidadController::class, 'index'])->name('index');
            Route::get('/create', [CapacidadController::class, 'create'])->name('create');
            Route::post('/', [CapacidadController::class, 'store'])->name('store');

            Route::get('/export/excel', [CapacidadController::class, 'exportExcel'])->name('export.excel');
            Route::get('/export/pdf', [CapacidadController::class, 'exportPdf'])->name('export.pdf');
            Route::get('/print', [CapacidadController::class, 'print'])->name('print');
            Route::delete('/destroy-multiple', [CapacidadController::class, 'destroyMultiple'])->name('destroy.multiple');

            Route::get('/{id}', [CapacidadController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [CapacidadController::class, 'edit'])->name('edit');
            Route::put('/{id}', [CapacidadController::class, 'update'])->name('update');
            Route::delete('/{id}', [CapacidadController::class, 'destroy'])->name('destroy');
        });

        // Tipo Producto General - RUTAS CORREGIDAS
        Route::prefix('tipo-producto-general')->name('tipo-producto-general.')->middleware('permission:view,organizacion')->group(function () {
            Route::get('/', [TipoProductoGeneralController::class, 'index'])->name('index');
            Route::get('/create', [TipoProductoGeneralController::class, 'create'])->name('create');
            Route::post('/', [TipoProductoGeneralController::class, 'store'])->name('store');

            Route::get('/export/excel', [TipoProductoGeneralController::class, 'exportExcel'])->name('export.excel');
            Route::get('/export/pdf', [TipoProductoGeneralController::class, 'exportPdf'])->name('export.pdf');
            Route::get('/print', [TipoProductoGeneralController::class, 'print'])->name('print');
            Route::delete('/destroy-multiple', [TipoProductoGeneralController::class, 'destroyMultiple'])->name('destroy.multiple');

            Route::get('/{id}', [TipoProductoGeneralController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [TipoProductoGeneralController::class, 'edit'])->name('edit');
            Route::put('/{id}', [TipoProductoGeneralController::class, 'update'])->name('update');
            Route::delete('/{id}', [TipoProductoGeneralController::class, 'destroy'])->name('destroy');
        });

        // Tipo Producto - RUTAS CORREGIDAS
        Route::prefix('tipo-producto')->name('tipo-producto.')->middleware('permission:view,organizacion')->group(function () {
            Route::get('/', [TipoProductoController::class, 'index'])->name('index');
            Route::get('/create', [TipoProductoController::class, 'create'])->name('create');
            Route::post('/', [TipoProductoController::class, 'store'])->name('store');

            Route::get('/export/excel', [TipoProductoController::class, 'exportExcel'])->name('export.excel');
            Route::get('/export/pdf', [TipoProductoController::class, 'exportPdf'])->name('export.pdf');
            Route::get('/print', [TipoProductoController::class, 'print'])->name('print');
            Route::delete('/destroy-multiple', [TipoProductoController::class, 'destroyMultiple'])->name('destroy.multiple');

            Route::get('/{id}', [TipoProductoController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [TipoProductoController::class, 'edit'])->name('edit');
            Route::put('/{id}', [TipoProductoController::class, 'update'])->name('update');
            Route::delete('/{id}', [TipoProductoController::class, 'destroy'])->name('destroy');
        });

        // Tipo Contrato Cubano - RUTAS CORREGIDAS
        Route::prefix('tipo-ctto-cubano')->name('tipo-ctto-cubano.')->middleware('permission:view,organizacion')->group(function () {
            Route::get('/', [TipoCttoCubanoController::class, 'index'])->name('index');
            Route::get('/create', [TipoCttoCubanoController::class, 'create'])->name('create');
            Route::post('/', [TipoCttoCubanoController::class, 'store'])->name('store');

            Route::get('/export/excel', [TipoCttoCubanoController::class, 'exportExcel'])->name('export.excel');
            Route::get('/export/pdf', [TipoCttoCubanoController::class, 'exportPdf'])->name('export.pdf');
            Route::get('/print', [TipoCttoCubanoController::class, 'print'])->name('print');
            Route::delete('/destroy-multiple', [TipoCttoCubanoController::class, 'destroyMultiple'])->name('destroy.multiple');

            Route::get('/{id}', [TipoCttoCubanoController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [TipoCttoCubanoController::class, 'edit'])->name('edit');
            Route::put('/{id}', [TipoCttoCubanoController::class, 'update'])->name('update');
            Route::delete('/{id}', [TipoCttoCubanoController::class, 'destroy'])->name('destroy');
        });

        // Tipo Respuesta - RUTAS CORREGIDAS
        Route::prefix('tipo-respuesta')->name('tipo-respuesta.')->middleware('permission:view,organizacion')->group(function () {
            Route::get('/', [TipoRespuestaController::class, 'index'])->name('index');
            Route::get('/create', [TipoRespuestaController::class, 'create'])->name('create');
            Route::post('/', [TipoRespuestaController::class, 'store'])->name('store');

            Route::get('/export/excel', [TipoRespuestaController::class, 'exportExcel'])->name('export.excel');
            Route::get('/export/pdf', [TipoRespuestaController::class, 'exportPdf'])->name('export.pdf');
            Route::get('/print', [TipoRespuestaController::class, 'print'])->name('print');
            Route::delete('/destroy-multiple', [TipoRespuestaController::class, 'destroyMultiple'])->name('destroy.multiple');

            Route::get('/{id}', [TipoRespuestaController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [TipoRespuestaController::class, 'edit'])->name('edit');
            Route::put('/{id}', [TipoRespuestaController::class, 'update'])->name('update');
            Route::delete('/{id}', [TipoRespuestaController::class, 'destroy'])->name('destroy');
        });

        // Momento CC - RUTAS CORREGIDAS
        Route::prefix('momento-cc')->name('momento-cc.')->middleware('permission:view,organizacion')->group(function () {
            Route::get('/', [MomentoCCController::class, 'index'])->name('index');
            Route::get('/create', [MomentoCCController::class, 'create'])->name('create');
            Route::post('/', [MomentoCCController::class, 'store'])->name('store');

            Route::get('/export/excel', [MomentoCCController::class, 'exportExcel'])->name('export.excel');
            Route::get('/export/pdf', [MomentoCCController::class, 'exportPdf'])->name('export.pdf');
            Route::get('/print', [MomentoCCController::class, 'print'])->name('print');
            Route::delete('/destroy-multiple', [MomentoCCController::class, 'destroyMultiple'])->name('destroy.multiple');

            Route::get('/{id}', [MomentoCCController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [MomentoCCController::class, 'edit'])->name('edit');
            Route::put('/{id}', [MomentoCCController::class, 'update'])->name('update');
            Route::delete('/{id}', [MomentoCCController::class, 'destroy'])->name('destroy');
        });

        // Momento SOE - RUTAS CORREGIDAS
        Route::prefix('momento-soe')->name('momento-soe.')->middleware('permission:view,organizacion')->group(function () {
            Route::get('/', [MomentoSOEController::class, 'index'])->name('index');
            Route::get('/create', [MomentoSOEController::class, 'create'])->name('create');
            Route::post('/', [MomentoSOEController::class, 'store'])->name('store');

            Route::get('/export/excel', [MomentoSOEController::class, 'exportExcel'])->name('export.excel');
            Route::get('/export/pdf', [MomentoSOEController::class, 'exportPdf'])->name('export.pdf');
            Route::get('/print', [MomentoSOEController::class, 'print'])->name('print');
            Route::delete('/destroy-multiple', [MomentoSOEController::class, 'destroyMultiple'])->name('destroy.multiple');

            Route::get('/{id}', [MomentoSOEController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [MomentoSOEController::class, 'edit'])->name('edit');
            Route::put('/{id}', [MomentoSOEController::class, 'update'])->name('update');
            Route::delete('/{id}', [MomentoSOEController::class, 'destroy'])->name('destroy');
        });

        // Nomenclador Actualizar - RUTAS CORREGIDAS
        Route::prefix('actualizar')->name('actualizar.')->middleware('permission:view,organizacion')->group(function () {
            Route::get('/', [NomencladorActualizarController::class, 'index'])->name('index');
            Route::get('/create', [NomencladorActualizarController::class, 'create'])->name('create');
            Route::post('/', [NomencladorActualizarController::class, 'store'])->name('store');

            Route::get('/export/excel', [NomencladorActualizarController::class, 'exportExcel'])->name('export.excel');
            Route::get('/export/pdf', [NomencladorActualizarController::class, 'exportPdf'])->name('export.pdf');
            Route::get('/print', [NomencladorActualizarController::class, 'print'])->name('print');
            Route::delete('/destroy-multiple', [NomencladorActualizarController::class, 'destroyMultiple'])->name('destroy.multiple');

            Route::get('/{id}', [NomencladorActualizarController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [NomencladorActualizarController::class, 'edit'])->name('edit');
            Route::put('/{id}', [NomencladorActualizarController::class, 'update'])->name('update');
            Route::delete('/{id}', [NomencladorActualizarController::class, 'destroy'])->name('destroy');

            // RUTA ESPECIAL
            Route::post('/run', [NomencladorActualizarController::class, 'run'])->name('run');
        });

        // Especialistas - RUTAS CORREGIDAS
        Route::prefix('specialists')->name('specialists.')->middleware('permission:view,organizacion')->group(function () {
            Route::get('/', [SpecialistController::class, 'index'])->name('index');
            Route::get('/create', [SpecialistController::class, 'create'])->name('create');
            Route::post('/', [SpecialistController::class, 'store'])->name('store');

            Route::get('/export/excel', [SpecialistController::class, 'exportExcel'])->name('export.excel');
            Route::get('/export/pdf', [SpecialistController::class, 'exportPdf'])->name('export.pdf');
            Route::get('/print', [SpecialistController::class, 'print'])->name('print');
            Route::delete('/destroy-multiple', [SpecialistController::class, 'destroyMultiple'])->name('destroy.multiple');

            Route::get('/{id}', [SpecialistController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [SpecialistController::class, 'edit'])->name('edit');
            Route::put('/{id}', [SpecialistController::class, 'update'])->name('update');
            Route::delete('/{id}', [SpecialistController::class, 'destroy'])->name('destroy');
        });

        // Tipos de Usuario - RUTAS CORREGIDAS
        Route::prefix('user-types')->name('user-types.')->middleware('permission:view,usuarios')->group(function () {
            Route::get('/', [UserTypeController::class, 'index'])->name('index');
            Route::get('/create', [UserTypeController::class, 'create'])->name('create');
            Route::post('/', [UserTypeController::class, 'store'])->name('store');

            Route::get('/export/excel', [UserTypeController::class, 'exportExcel'])->name('export.excel');
            Route::get('/export/pdf', [UserTypeController::class, 'exportPdf'])->name('export.pdf');
            Route::get('/print', [UserTypeController::class, 'print'])->name('print');
            Route::delete('/destroy-multiple', [UserTypeController::class, 'destroyMultiple'])->name('destroy.multiple');

            Route::get('/{id}', [UserTypeController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [UserTypeController::class, 'edit'])->name('edit');
            Route::put('/{id}', [UserTypeController::class, 'update'])->name('update');
            Route::delete('/{id}', [UserTypeController::class, 'destroy'])->name('destroy');
        });

        // OSDE - RUTAS CORREGIDAS
        Route::prefix('osde')->name('osde.')->middleware('permission:view,organizacion')->group(function () {
            Route::get('/', [OSDEController::class, 'index'])->name('index');
            Route::get('/create', [OSDEController::class, 'create'])->name('create');
            Route::post('/', [OSDEController::class, 'store'])->name('store');

            Route::get('/export/excel', [OSDEController::class, 'exportExcel'])->name('export.excel');
            Route::get('/export/pdf', [OSDEController::class, 'exportPdf'])->name('export.pdf');
            Route::get('/print', [OSDEController::class, 'print'])->name('print');
            Route::delete('/destroy-multiple', [OSDEController::class, 'destroyMultiple'])->name('destroy.multiple');

            Route::get('/{id}', [OSDEController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [OSDEController::class, 'edit'])->name('edit');
            Route::put('/{id}', [OSDEController::class, 'update'])->name('update');
            Route::delete('/{id}', [OSDEController::class, 'destroy'])->name('destroy');
        });

        // Áreas - RUTAS CORREGIDAS
        Route::prefix('areas')->name('areas.')->middleware('permission:view,organizacion')->group(function () {
            Route::get('/', [AreaController::class, 'index'])->name('index');
            Route::get('/create', [AreaController::class, 'create'])->name('create');
            Route::post('/', [AreaController::class, 'store'])->name('store');

            Route::get('/export/excel', [AreaController::class, 'exportExcel'])->name('export.excel');
            Route::get('/export/pdf', [AreaController::class, 'exportPdf'])->name('export.pdf');
            Route::get('/print', [AreaController::class, 'print'])->name('print');
            Route::delete('/destroy-multiple', [AreaController::class, 'destroyMultiple'])->name('destroy.multiple');

            Route::get('/{id}', [AreaController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [AreaController::class, 'edit'])->name('edit');
            Route::put('/{id}', [AreaController::class, 'update'])->name('update');
            Route::delete('/{id}', [AreaController::class, 'destroy'])->name('destroy');
        });

        // Centros de Balance - RUTAS CORREGIDAS
        Route::prefix('balance-centers')->name('balance-centers.')->middleware('permission:view,organizacion')->group(function () {
            Route::get('/', [BalanceCenterController::class, 'index'])->name('index');
            Route::get('/create', [BalanceCenterController::class, 'create'])->name('create');
            Route::post('/', [BalanceCenterController::class, 'store'])->name('store');

            Route::get('/export/excel', [BalanceCenterController::class, 'exportExcel'])->name('export.excel');
            Route::get('/export/pdf', [BalanceCenterController::class, 'exportPdf'])->name('export.pdf');
            Route::get('/print', [BalanceCenterController::class, 'print'])->name('print');
            Route::delete('/destroy-multiple', [BalanceCenterController::class, 'destroyMultiple'])->name('destroy.multiple');

            Route::get('/{id}', [BalanceCenterController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [BalanceCenterController::class, 'edit'])->name('edit');
            Route::put('/{id}', [BalanceCenterController::class, 'update'])->name('update');
            Route::delete('/{id}', [BalanceCenterController::class, 'destroy'])->name('destroy');
        });

        // Clasificaciones - RUTAS CORREGIDAS
        Route::prefix('classifications')->name('classifications.')->middleware('permission:view,organizacion')->group(function () {
            Route::get('/', [ClassificationController::class, 'index'])->name('index');
            Route::get('/create', [ClassificationController::class, 'create'])->name('create');
            Route::post('/', [ClassificationController::class, 'store'])->name('store');

            Route::get('/export/excel', [ClassificationController::class, 'exportExcel'])->name('export.excel');
            Route::get('/export/pdf', [ClassificationController::class, 'exportPdf'])->name('export.pdf');
            Route::get('/print', [ClassificationController::class, 'print'])->name('print');
            Route::delete('/destroy-multiple', [ClassificationController::class, 'destroyMultiple'])->name('destroy.multiple');

            Route::get('/{id}', [ClassificationController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [ClassificationController::class, 'edit'])->name('edit');
            Route::put('/{id}', [ClassificationController::class, 'update'])->name('update');
            Route::delete('/{id}', [ClassificationController::class, 'destroy'])->name('destroy');
        });

        // Tipo Proveedor - RUTAS CORREGIDAS
        Route::prefix('tipo-proveedor')->name('tipo-proveedor.')->middleware('permission:view,proveedores')->group(function () {
            Route::get('/', [TipoProveedorController::class, 'index'])->name('index');
            Route::get('/create', [TipoProveedorController::class, 'create'])->name('create');
            Route::post('/', [TipoProveedorController::class, 'store'])->name('store');

            Route::get('/export/excel', [TipoProveedorController::class, 'exportExcel'])->name('export.excel');
            Route::get('/export/pdf', [TipoProveedorController::class, 'exportPdf'])->name('export.pdf');
            Route::get('/print', [TipoProveedorController::class, 'print'])->name('print');
            Route::delete('/destroy-multiple', [TipoProveedorController::class, 'destroyMultiple'])->name('destroy.multiple');

            Route::get('/{id}', [TipoProveedorController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [TipoProveedorController::class, 'edit'])->name('edit');
            Route::put('/{id}', [TipoProveedorController::class, 'update'])->name('update');
            Route::delete('/{id}', [TipoProveedorController::class, 'destroy'])->name('destroy');
        });

    }); // Fin del grupo de nomencladores

    // ------------------------------------------------------------
    // Usuarios
    Route::get('/usuarios/{user}/permisos', [UserPermissionController::class, 'edit'])->name('usuarios.permissions.edit')->middleware('auth');
Route::put('/usuarios/{user}/permisos', [UserPermissionController::class, 'update'])->name('usuarios.permissions.update')->middleware('auth');

Route::prefix('usuarios')->name('usuarios.')->middleware('permission:view,usuarios')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/', [UserController::class, 'store'])->name('store');

        // Rutas de exportación (GET - sin parámetros)
        Route::get('/export/excel', [UserController::class, 'exportExcel'])->name('export.excel');
        Route::get('/export/pdf', [UserController::class, 'exportPdf'])->name('export.pdf');
        Route::get('/print', [UserController::class, 'print'])->name('print');
        Route::delete('/destroy-multiple', [UserController::class, 'destroyMultiple'])->name('destroy.multiple');

        // Rutas con parámetros (ahora reciben Usuario - string)
        Route::get('/{usuario}', [UserController::class, 'show'])->name('show');
        Route::get('/{usuario}/edit', [UserController::class, 'edit'])->name('edit');
        Route::put('/{usuario}', [UserController::class, 'update'])->name('update');
        Route::delete('/{usuario}', [UserController::class, 'destroy'])->name('destroy');
    });

    // ------------------------------------------------------------
    // Infraestructura / sistema
    Route::prefix('infra')->name('infra.')->middleware('permission:view,usuarios')->group(function () {
        Route::get('/cache', [CacheController::class, 'index'])->name('cache.index');
        Route::get('/cache-locks', [CacheLockController::class, 'index'])->name('cache-locks.index');
        Route::get('/dtproperties', [DtpropertyController::class, 'index'])->name('dtproperties.index');
        Route::get('/failed-jobs', [FailedJobController::class, 'index'])->name('failed-jobs.index');
        Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
        Route::get('/job-batches', [JobBatchController::class, 'index'])->name('job-batches.index');
        Route::get('/migrations', [MigrationController::class, 'index'])->name('migrations.index');
        Route::get('/password-resets', [PasswordResetTokenController::class, 'index'])->name('password-resets.index');
        Route::get('/sessions', [SessionController::class, 'index'])->name('sessions.index');
    });

    // ============================================================
    // RUTAS API PARA AUTOCOMPLETADO (AJAX)
    // Usadas por los módulos ProveedorSalirMercado y SalidaMercado
    // ============================================================
    Route::get('api/tipos-producto/search', [ProveedorSalirMercadoController::class, 'searchTipoProducto'])
        ->name('api.tipos-producto.search');
    Route::get('api/proveedores/by-tipo', [ProveedorSalirMercadoController::class, 'getProveedoresByTipo'])
        ->name('api.proveedores.by-tipo');

}); // Cierre del middleware auth
Route::get("/health", [HealthController::class, "index"])->name("health");

// --- Modulos de gestion (auditoria, notificaciones, busqueda, archivos, vencimientos) ---
use App\Http\Controllers\AuditController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\ArchivoController;
use App\Http\Controllers\VencimientoController;

Route::middleware(['auth'])->group(function () {
    Route::get('/auditoria', [AuditController::class, 'index'])->name('auditoria.index');
    Route::get('/notificaciones', [NotificationController::class, 'index'])->name('notificaciones.index');
    Route::post('/notificaciones/{id}/leer', [NotificationController::class, 'read'])->name('notificaciones.read');
    Route::post('/notificaciones/leer-todas', [NotificationController::class, 'readAll'])->name('notificaciones.readAll');
    Route::get('/buscar', SearchController::class)->name('buscar');
    Route::get('/documentos', [ArchivoController::class, 'index'])->name('documentos.index');
    Route::post('/documentos', [ArchivoController::class, 'store'])->name('documentos.store');
    Route::get('/documentos/{document}/download', [ArchivoController::class, 'download'])->name('documentos.download');
    Route::delete('/documentos/{document}', [ArchivoController::class, 'destroy'])->name('documentos.destroy');
    Route::get('/vencimientos', [VencimientoController::class, 'index'])->name('vencimientos.index');
});

use App\Http\Controllers\EstadoController;
Route::middleware(['auth'])->group(function () {
    Route::get('/estados', [EstadoController::class, 'index'])->name('estados.index');
    Route::put('/estados/{solicitud}', [EstadoController::class, 'update'])->name('estados.update');
});

require __DIR__ . "/logistica.php";

Route::view("/manual", "manual")->name("manual")->middleware("auth");
Route::get('/manual/pdf', function () {
    if (request()->query('lang') === 'en') {
        $archivo = storage_path('app/public/Manual_SCCI_2026_EN.pdf');
        if (is_file($archivo)) return response()->download($archivo, 'Manual_SCCI_2026_EN.pdf');
    }
    $html = view('manual_pdf')->render();
    // Quitar cualquier esquema+host para que dompdf cargue las imágenes desde public/
    $html = preg_replace('#https?://[^/]+#i', '', $html);
    return Pdf::loadHTML($html)
        ->setPaper('a4', 'portrait')
        ->setOptions([
            'defaultFont' => 'DejaVu Sans',
            'isRemoteEnabled' => false,
            'chroot' => public_path(),
        ])
        ->download('Manual_SCCI_2026.pdf');
})->name('manual.pdf')->middleware('auth');

Route::get('/mi-trabajo', [MiTrabajoController::class, 'index'])->name('mi.trabajo')->middleware('auth');
Route::get('/normalizacion', [NormalizacionController::class, 'index'])->name('normalizacion.index')->middleware('auth');
Route::post('/normalizacion/fusionar', [NormalizacionController::class, 'apply'])->name('normalizacion.apply')->middleware('auth');

Route::get('/plataforma/observabilidad', [EnterpriseController::class, 'observabilidad'])->name('plataforma.observabilidad')->middleware('auth');
Route::post('/offline/sync', [EnterpriseController::class, 'offlineSync'])->name('offline.sync')->middleware('auth');

// Tres olas de madurez: cumplimiento comercial, compras/sourcing y gobernanza.
Route::prefix('waves')->name('waves.')->middleware('permission:view,operaciones')->group(function () {
    Route::get('/cumplimiento',      [WavesController::class, 'cumplimiento'])->name('cumplimiento');
    Route::post('/assess',           [WavesController::class, 'assess'])->name('assess');
    Route::post('/screen',           [WavesController::class, 'screen'])->name('screen');
    Route::post('/license',          [WavesController::class, 'license'])->name('license');
    Route::get('/obligaciones',      [WavesController::class, 'obligaciones'])->name('obligaciones');
    Route::post('/obligacion',       [WavesController::class, 'obligacion'])->name('obligacion');
    Route::post('/renovacion',       [WavesController::class, 'renovacion'])->name('renovacion');
    Route::post('/obligacion/{id}/completar', [WavesController::class, 'obligacionCompletar'])->name('obligacion.completar');
    Route::get('/compras',           [WavesController::class, 'compras'])->name('compras');
    Route::post('/po',               [WavesController::class, 'po'])->name('po');
    Route::post('/invoice',          [WavesController::class, 'invoice'])->name('invoice');
    Route::post('/invoice/{id}/match',[WavesController::class, 'match'])->name('invoice.match');
    Route::post('/po/{id}/receive',  [WavesController::class, 'receive'])->name('po.receive');
    Route::get('/sourcing',          [WavesController::class, 'sourcing'])->name('sourcing');
    Route::post('/rfq',              [WavesController::class, 'rfq'])->name('rfq');
    Route::post('/bid',              [WavesController::class, 'bid'])->name('bid');
    Route::post('/evaluate',         [WavesController::class, 'evaluate'])->name('evaluate');
    Route::get('/riesgo',            [WavesController::class, 'riesgo'])->name('riesgo');
    Route::post('/supplier',         [WavesController::class, 'supplier'])->name('supplier');
    Route::post('/finding',          [WavesController::class, 'finding'])->name('finding');
    Route::get('/flujos',            [WavesController::class, 'flujos'])->name('flujos');
    Route::post('/rule',             [WavesController::class, 'rule'])->name('rule');
    Route::post('/delegate',         [WavesController::class, 'delegate'])->name('delegate');
    Route::post('/task',             [WavesController::class, 'task'])->name('task');
    Route::post('/task/{id}/update', [WavesController::class, 'taskUpdate'])->name('task.update');
    Route::post('/workflow/escalar', [WavesController::class, 'workflowEscalar'])->name('workflow.escalar');
    Route::get('/spend',             [WavesController::class, 'spend'])->name('spend');
    Route::post('/spend/refresh',    [WavesController::class, 'spendRefresh'])->name('spend.refresh');
    Route::get('/ai',                [WavesAiController::class, 'index'])->name('ai');
    Route::post('/ai/clasificar',    [WavesAiController::class, 'clasificar'])->name('ai.clasificar');
    Route::post('/ai/obligaciones',  [WavesAiController::class, 'obligaciones'])->name('ai.obligaciones');
    Route::post('/ai/excepcion',     [WavesAiController::class, 'excepcion'])->name('ai.excepcion');
    Route::post('/ai/adjudicacion',  [WavesAiController::class, 'adjudicacion'])->name('ai.adjudicacion');
    Route::post('/ai/riesgo',        [WavesAiController::class, 'riesgo'])->name('ai.riesgo');
    Route::post('/ai/spend',         [WavesAiController::class, 'spend'])->name('ai.spend');
});

Route::middleware(['auth'])->prefix('ventaja')->name('ventaja.')->middleware('permission:view,dashboard')->group(function () {
    Route::get('/', [App\Http\Controllers\CompetitiveAdvantageController::class, 'index'])->name('index');
    Route::post('/predict', [App\Http\Controllers\CompetitiveAdvantageController::class, 'predict'])->name('predict');
    Route::post('/alert/{id}/status', [App\Http\Controllers\CompetitiveAdvantageController::class, 'alertStatus'])->name('alert.status');
    Route::post('/rule', [App\Http\Controllers\CompetitiveAdvantageController::class, 'ruleStore'])->name('rule.store');
    Route::post('/rule/{id}/toggle', [App\Http\Controllers\CompetitiveAdvantageController::class, 'ruleToggle'])->name('rule.toggle');
    Route::post('/landed', [App\Http\Controllers\CompetitiveAdvantageController::class, 'simulateLandedCost'])->name('landed');
    Route::post('/draft', [App\Http\Controllers\CompetitiveAdvantageController::class, 'draftStore'])->name('draft.store');
    Route::post('/draft/{id}/approve', [App\Http\Controllers\CompetitiveAdvantageController::class, 'draftApprove'])->name('draft.approve');
    Route::post('/draft/{id}/reject', [App\Http\Controllers\CompetitiveAdvantageController::class, 'draftReject'])->name('draft.reject');
    Route::post('/playbook', [App\Http\Controllers\CompetitiveAdvantageController::class, 'playbookStore'])->name('playbook.store');
    Route::post('/playbook/run', [App\Http\Controllers\CompetitiveAdvantageController::class, 'playbookRun'])->name('playbook.run');
    Route::post('/quality', [App\Http\Controllers\CompetitiveAdvantageController::class, 'qualityCompute'])->name('quality');
    Route::post('/benchmark', [App\Http\Controllers\CompetitiveAdvantageController::class, 'benchmarkCompute'])->name('benchmark');
    Route::post('/reconcile', [App\Http\Controllers\CompetitiveAdvantageController::class, 'reconciliationCompute'])->name('reconcile');
    Route::post('/reconcile/{id}/resolve', [App\Http\Controllers\CompetitiveAdvantageController::class, 'reconciliationResolve'])->name('reconcile.resolve');
    Route::get('/slo', [App\Http\Controllers\CompetitiveAdvantageController::class, 'sloDashboard'])->name('slo');
    Route::post('/slo/run', [App\Http\Controllers\CompetitiveAdvantageController::class, 'sloRun'])->middleware('throttle:10,1')->name('slo.run');
    Route::post('/integration', [App\Http\Controllers\CompetitiveAdvantageController::class, 'integrationStore'])->name('integration.store');
    Route::post('/integration/{id}/toggle', [App\Http\Controllers\CompetitiveAdvantageController::class, 'integrationToggle'])->name('integration.toggle');
    Route::post('/field', [App\Http\Controllers\CompetitiveAdvantageController::class, 'fieldOpStore'])->name('field.store');
    Route::post('/scan', [App\Http\Controllers\CompetitiveAdvantageController::class, 'scanStore'])->name('scan.store');
    Route::post('/dossier', [App\Http\Controllers\CompetitiveAdvantageController::class, 'dossierStore'])->name('dossier.store');
});

Route::post('/i18n/collect', function () {
    $items = request()->input('textos', []);
    $archivo = storage_path('app/ai/i18n_pending.json');
    $actual = is_file($archivo) ? (json_decode((string) file_get_contents($archivo), true) ?: []) : [];
    if (is_array($items)) {
        foreach ($items as $t) {
            $t = trim((string) $t);
            if ($t !== '' && mb_strlen($t) <= 60) $actual[md5($t)] = $t;
        }
    }
    file_put_contents($archivo, json_encode($actual, JSON_UNESCAPED_UNICODE));
    return response()->json(['ok' => true, 'pendientes' => count($actual)]);
})->name('i18n.collect');

Route::get('/idioma/{locale}', function (string $locale) {
    if (in_array($locale, ['es', 'en'], true)) session()->put('scci_locale', $locale);
    return back();
})->name('idioma');

Route::prefix('datos')->name('datos.')->middleware('auth')->middleware('permission:view,dashboard')->group(function () {
    Route::get('/',                  [DatosRelacionadosController::class, 'index'])->name('index');
    Route::post('/salidas/importar', [DatosRelacionadosController::class, 'importarSalidas'])->name('salidas.importar');
    Route::post('/clientes/importar',[DatosRelacionadosController::class, 'importarClientes'])->name('clientes.importar');
    Route::post('/general/crear',    [DatosRelacionadosController::class, 'crearGeneral'])->name('general.crear');
    Route::post('/general/auto',     [DatosRelacionadosController::class, 'generarGenerales'])->name('general.auto');
});

// Plataforma: configuración, sesiones, webhooks, estados, documentos, BI y finanzas
Route::prefix('plataforma')->name('plataforma.')->middleware('auth')->middleware('permission:view,dashboard')->group(function () {
    Route::get('/configuracion',        [PlataformaController::class, 'settingsIndex'])->name('settings.index');
    Route::post('/configuracion',       [PlataformaController::class, 'settingsSave'])->name('settings.save');
    Route::get('/sesiones',             [PlataformaController::class, 'sessionsIndex'])->name('sessions.index');
    Route::post('/sesiones/revocar',    [PlataformaController::class, 'sessionRevoke'])->name('session.revoke');
    Route::get('/webhooks',             [PlataformaController::class, 'webhooksIndex'])->name('webhooks.index');
    Route::post('/webhooks',            [PlataformaController::class, 'webhookStore'])->name('webhooks.store');
    Route::get('/webhooks/{id}/toggle', [PlataformaController::class, 'webhookToggle'])->name('webhooks.toggle');
    Route::get('/webhooks/{id}/test',   [PlataformaController::class, 'webhookTest'])->name('webhooks.test');
    Route::get('/webhooks/{id}/retry',  [PlataformaController::class, 'webhookRetry'])->name('webhooks.retry');
    Route::get('/estados',              [PlataformaController::class, 'estados'])->name('estados.index');
    Route::post('/estados',             [PlataformaController::class, 'estadoStore'])->name('estados.store');
    Route::get('/documentos',           [PlataformaController::class, 'documentos'])->name('documentos.index');
    Route::post('/carpetas',            [PlataformaController::class, 'carpetaStore'])->name('carpetas.store');
    Route::post('/documentos',          [PlataformaController::class, 'documentoStore'])->name('documentos.store');
    Route::post('/documentos/{id}/version', [PlataformaController::class, 'versionStore'])->name('documentos.version');
    Route::get('/bi',                   [PlataformaController::class, 'bi'])->name('bi.index');
    Route::post('/bi/refresh',          [PlataformaController::class, 'biRefresh'])->name('bi.refresh');
    Route::get('/finanzas',             [PlataformaController::class, 'finanzas'])->name('finanzas.index');
    Route::get('/finanzas/export',      [PlataformaController::class, 'exportContable'])->name('finanzas.export');
    Route::post('/push/subscribe',      [PlataformaController::class, 'pushSubscribe'])->name('push.subscribe');
    Route::get('/push/send',            [PlataformaController::class, 'pushSend'])->name('push.send');
});
Route::get('/ui/columnas',  [ColumnasController::class, 'show'])->name('ui.columnas.show')->middleware('auth');
Route::post('/ui/columnas', [ColumnasController::class, 'save'])->name('ui.columnas.save')->middleware('auth');

// Funciones avanzadas
Route::get('/auth/sso', [AvanzadoController::class, 'sso'])->name('auth.sso');
Route::prefix('avanzado')->name('avanzado.')->middleware('permission:view,dashboard')->group(function () {
    Route::get('/twofa',                 [AvanzadoController::class, 'twoFactorSetup'])->name('twofa.setup');
    Route::post('/twofa/enable',         [AvanzadoController::class, 'twoFactorEnable'])->name('twofa.enable');
    Route::post('/twofa/disable',        [AvanzadoController::class, 'twoFactorDisable'])->name('twofa.disable');
    Route::get('/twofa/verify',          [AvanzadoController::class, 'twoFactorForm'])->name('twofa.verify');
    Route::post('/twofa/verify',         [AvanzadoController::class, 'twoFactorVerify'])->name('twofa.verify.post');
    Route::post('/firma/{id}',           [AvanzadoController::class, 'firmaStore'])->name('firma.store');
    Route::post('/clausulas/{id}',       [AvanzadoController::class, 'clausulaStore'])->name('clausula.store');
    Route::delete('/clausulas/{id}',     [AvanzadoController::class, 'clausulaDelete'])->name('clausula.delete');
    Route::get('/conciliacion',          [AvanzadoController::class, 'conciliacionIndex'])->name('conciliacion.index');
    Route::post('/conciliacion',         [AvanzadoController::class, 'conciliacionStore'])->name('conciliacion.store');
    Route::post('/conciliacion/{id}',    [AvanzadoController::class, 'conciliacionDecidir'])->name('conciliacion.decidir');
    Route::get('/scoring',               [AvanzadoController::class, 'scoringIndex'])->name('scoring.index');
    Route::get('/geomap',                [AvanzadoController::class, 'geomapIndex'])->name('geomap.index');
    Route::post('/geomap/coords',        [AvanzadoController::class, 'geomapCoords'])->name('geomap.coords');
    Route::get('/historial',             [AvanzadoController::class, 'historialIndex'])->name('historial.index');
    Route::post('/historial/{id}/restore',[AvanzadoController::class, 'historialRestore'])->name('historial.restore');
    Route::get('/notificaciones/count',  [AvanzadoController::class, 'notifCount'])->name('notif.count');
    Route::get('/solicitudes/ocr',       [AvanzadoController::class, 'solicitudOcrForm'])->name('solicitud.ocr.form');
    Route::post('/solicitudes/ocr',      [AvanzadoController::class, 'solicitudOcrProcess'])->name('solicitud.ocr.process');
});

// API: documentación y especificación OpenAPI
Route::get('/api/docs', [ApiController::class, 'docs'])->name('api.docs')->middleware('auth');
Route::get('/api/openapi.json', [ApiController::class, 'openapi'])->name('api.openapi')->middleware('auth');

// Flujos de aprobación
Route::prefix('aprobaciones')->name('aprobaciones.')->middleware('permission:view,dashboard')->group(function () {
    Route::get('/',              [AprobacionController::class, 'index'])->name('index');
    Route::get('/crear',         [AprobacionController::class, 'create'])->name('create');
    Route::post('/',             [AprobacionController::class, 'store'])->name('store');
    Route::get('/{aprobacion}',  [AprobacionController::class, 'show'])->name('show');
    Route::post('/{aprobacion}/{decision}', [AprobacionController::class, 'decidir'])->name('decidir');
});

// Mejoras transversales
Route::prefix('mejoras')->name('mejoras.')->middleware('permission:view,dashboard')->group(function () {
    Route::post('/filtros',            [MejorasController::class, 'filterSave'])->name('filtros.save');
    Route::get('/filtros/{id}/apply',  [MejorasController::class, 'filterApply'])->name('filtros.apply');
    Route::delete('/filtros/{id}',     [MejorasController::class, 'filterDelete'])->name('filtros.delete');
    Route::post('/preferencias',       [MejorasController::class, 'prefsUpdate'])->name('prefs.update');
    Route::post('/notas',              [MejorasController::class, 'noteStore'])->name('notas.store');
    Route::delete('/notas/{id}',       [MejorasController::class, 'noteDelete'])->name('notas.delete');
    Route::post('/edicion-masiva',     [MejorasController::class, 'bulkEdit'])->name('bulk.edit');
    Route::get('/ver-como/{id}',       [MejorasController::class, 'viewAs'])->name('vercomo');
    Route::get('/volver-usuario',      [MejorasController::class, 'viewBack'])->name('vercomo.back');
    Route::get('/salud',               [MejorasController::class, 'health'])->name('salud');
});

// Webhook de solo lectura para WhatsApp/Teams (token en .env)
Route::post('/ai/webhook', AiWebhookController::class)->name('ai.webhook');
Route::post('/webhook/slo', function (\Illuminate\Http\Request $request) {
    $secret = env('SLO_ALERT_SECRET', '');
    if ($secret && $request->query('token') !== $secret && $request->header('X-SLO-Token') !== $secret) {
        return response()->json(['ok'=>false,'error'=>'unauthorized'], 401);
    }
    $payload = $request->all();
    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('scci_predictive_alerts')) {
            \Illuminate\Support\Facades\DB::table('scci_predictive_alerts')->insert([
                'tipo'=>'slo_breach_webhook','entidad_tipo'=>'observabilidad','entidad_id'=>null,
                'titulo'=>'SLO webhook recibido','detalle'=>json_encode($payload, JSON_UNESCAPED_UNICODE),
                'riesgo'=>80,'estado'=>'abierta','datos'=>json_encode(['source'=>'webhook','ip'=>$request->ip()], JSON_UNESCAPED_UNICODE),
                'created_at'=>now(),'updated_at'=>now(),
            ]);
        }
        \App\Services\AuditService::log('slo_webhook_received','observabilidad',null,null,$payload);
    } catch (\Throwable $e) { return response()->json(['ok'=>false,'error'=>$e->getMessage()], 500); }
    return response()->json(['ok'=>true]);
})->name('webhook.slo');
