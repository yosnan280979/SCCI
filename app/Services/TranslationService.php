<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

/** Traducción ES→EN con caché permanente en base de datos (MyMemory, por lotes). */
class TranslationService
{
    public const OVERRIDES = [
        'Guardar' => 'Save', 'Cancelar' => 'Cancel', 'Volver' => 'Back', 'Filtrar' => 'Filter',
        'Limpiar' => 'Clear', 'Buscar' => 'Search', 'Nuevo' => 'New', 'Editar' => 'Edit',
        'Eliminar' => 'Delete', 'Ver' => 'View', 'Estado' => 'Status', 'Fecha' => 'Date',
        'Acciones' => 'Actions', 'Total' => 'Total', 'Pendiente' => 'Pending', 'Aprobado' => 'Approved',
        'Rechazado' => 'Rejected', 'Sí' => 'Yes', 'No' => 'No', 'Cerrar' => 'Close',
        'Bienvenido a SCCI' => 'Welcome to SCCI', 'Preparando tu entorno de trabajo...' => 'Preparing your workspace...',
        'Mi trabajo' => 'My work', 'Mi Perfil' => 'My profile', 'Cerrar Sesión' => 'Log out',
        'Panel de Control' => 'Dashboard', 'Dashboard' => 'Dashboard',
        'Inteligencia Comercial' => 'Business Intelligence', 'Agentes de IA' => 'AI Agents',
        'Asistente IA' => 'AI Assistant', 'Anomalías e IA' => 'Anomalies & AI',
        'Autocorrección IA' => 'AI Autocorrection', 'Duplicados IA' => 'AI Duplicates',
        'Importación inteligente' => 'Smart import', 'Solicitudes' => 'Requests',
        'Contratos' => 'Contracts', 'Asignaciones' => 'Assignments', 'Logística' => 'Logistics',
        'Contenedores' => 'Containers', 'Navieras' => 'Shipping lines', 'Puertos de Carga' => 'Load ports',
        'Reportes Generales' => 'General reports', 'Clientes y Proveedores' => 'Clients & Suppliers',
        'Usuarios' => 'Users', 'Auditoria' => 'Audit', 'Documentos' => 'Documents',
        'Vencimientos' => 'Expirations', 'Manual' => 'Manual', 'Aprobaciones' => 'Approvals',
        'Guardar corrección' => 'Save correction', 'Analizar ahora' => 'Analyze now',
        'Buscar correcciones' => 'Find corrections', 'Aplicar automáticamente' => 'Apply automatically',
        'Corregir alerta' => 'Fix alert', 'Leer' => 'Mark as read', 'Borrar' => 'Delete',
        'Proveedores' => 'Suppliers', 'Alertas' => 'Alerts', 'Crear' => 'Create',
        'Registros' => 'Records', 'Manual del sistema' => 'System manual',
        'Detalle' => 'Detail', 'Análisis' => 'Analysis', 'Contraseña' => 'Password',
        'Total de registros' => 'Total records', 'Seleccionar' => 'Select',
        'Listado de Solicitudes' => 'Request list', 'Lista de Contratos' => 'Contract list',
        'Listado de Clientes' => 'Client list', 'Lista Proveedores' => 'Supplier list',
        'Descripción Solicitudes' => 'Request descriptions', 'Descripción Contratos' => 'Contract descriptions',
        'Asignaciones por Solicitud' => 'Assignments by request', 'Proveedores por Solicitud' => 'Suppliers by request',
        'Datos Bancarios' => 'Bank details', 'Personal Extranjero' => 'Foreign staff',
        'Personal Cubano' => 'Cuban staff', 'Clientes Estatales' => 'State clients',
        'Clientes FGNE' => 'FGNE clients', 'Empresas Importadoras' => 'Importing companies',
        'Documentos Proveedores' => 'Supplier documents', 'Tipos de Proveedor' => 'Supplier types',
        'Países' => 'Countries', 'Bancos' => 'Banks', 'Monedas' => 'Currencies',
        'Nueva solicitud' => 'New request', 'Nuevo cliente' => 'New client',
        'Nuevo contrato' => 'New contract', 'Nuevo usuario' => 'New user',
        'Ver todas' => 'View all', 'Ver todos' => 'View all', 'Volver al inicio' => 'Back to start',
        'Buscar...' => 'Search...', 'Buscar usuario' => 'Search user',
        'Firma electrónica' => 'Electronic signature', 'Vencimientos próximos' => 'Upcoming expirations',
        'Anomalías y alertas predictivas' => 'Anomalies and predictive alerts',
        'Sistema de Control de Contratación e Importaciones' => 'Procurement and Import Control System',
        'Crear Solicitud' => 'Create request', 'Todos los clientes' => 'All clients',
        'Todos los proveedores' => 'All suppliers', 'Todos los tipos' => 'All types',
        'Todos' => 'All', 'No. Solicitud' => 'Request No.', 'Fecha Solicitud' => 'Request date',
        'Año Solicitud' => 'Request year', 'Sin solicitudes con estos filtros.' => 'No requests with these filters.',
        'Enviar solicitud a aprobación' => 'Send request for approval', 'ID del registro (opcional)' => 'Record ID (optional)',
        'Solicitudes enviadas para revisión y decisión del administrador.' => 'Requests submitted for administrator review and decision.',
        'No hay registros' => 'No records', 'País Proveedor' => 'Supplier country',
        'Proveedor Activo' => 'Active supplier', 'Proveedor Inactivo' => 'Inactive supplier',
        'Código Proveedor:' => 'Supplier code:', 'Tipo de Proveedor:' => 'Supplier type:',
        'Fecha Creación:' => 'Creation date:', 'Contacto:' => 'Contact:',
        'Dirección Proveedor:' => 'Supplier address:', 'Fecha Contrato:' => 'Contract date:',
        'Vigencia Contrato:' => 'Contract validity:', 'Registro Mercantil:' => 'Commercial registry:',
        'Seleccionar DITEC' => 'Select DITEC', 'Seleccionar Proveedor' => 'Select supplier',
        'Proveedor *' => 'Supplier *', 'No hay B/L con los filtros seleccionados.' => 'No B/L matched the selected filters.',
        'B/L del origen seleccionado' => 'B/L for the selected origin',
        'Configurar coordenadas de países (administrador)' => 'Configure country coordinates (admin)',
        'Relaciones Proveedor - DITEC' => 'Supplier–DITEC relationships',
        'Listado de Relaciones Proveedor-DITEC' => 'Supplier–DITEC relationship list',
        'Todos los derechos reservados' => 'All rights reserved', 'Creado por' => 'Created by',
        '➕ Crear Solicitud' => '➕ Create request', '🗑️ Eliminar Seleccionados' => '🗑️ Delete selected',
        '✕ Eliminar' => '✕ Delete', '✏️ Editar' => '✏️ Edit', '👁️ Ver' => '👁️ View',
        '📊 Excel' => '📊 Excel', '📄 PDF' => '📄 PDF', '🖨️ Imprimir' => '🖨️ Print',
        'Listado de Contratos' => 'Contract list', '➕ Crear Contrato' => '➕ Create contract',
        'Listado de Clientes' => 'Client list', '➕ Nuevo Cliente' => '➕ New client',
        'Lista de Proveedores' => 'Supplier list', 'Listado de Solicitudes' => 'Request list',
        '➕ Crear Solicitud' => '➕ Create request', 'Buscar por usuario' => 'Search by user',
        'No. Contrato' => 'Contract No.', 'Proveedor' => 'Supplier', 'Moneda' => 'Currency',
        'Forma de Pago' => 'Payment method', 'Concluido' => 'Completed', 'Cancelado' => 'Cancelled',
        'Observaciones' => 'Notes', 'Valor USD' => 'USD value', 'Valor MN' => 'Local currency value',
        'F. Rec. Sol' => 'Request received date', 'F. Acept. Aduana' => 'Customs acceptance date',
        'Descripción' => 'Description', 'Asignado' => 'Assigned', 'Seleccionar todo' => 'Select all',
        'Limpiar selección' => 'Clear selection', 'Excel' => 'Excel', 'PDF' => 'PDF',
        'Fecha Bases' => 'Bases date', 'Bases Presentadas' => 'Submitted bases',
        'Con bases:' => 'With bases:', 'Sin bases:' => 'Without bases:',
        'Total:' => 'Total:', 'Proveedores activos' => 'Active suppliers',
        // Valores de datos y estados que aparecen dentro de las tablas.
        'Sí' => 'Yes', 'No' => 'No', 'N/A' => 'N/A', 'Activo' => 'Active', 'Inactivo' => 'Inactive',
        'HABILITADO' => 'Enabled', 'EXTRAIDO' => 'Extracted', 'DEVUELTO' => 'Returned',
        'EN_TRANSITO' => 'In transit', 'EN_AFORO' => 'Customs inspection', 'RETENIDO' => 'Retained',
        'DESCARGADO' => 'Unloaded', 'ENTREGADO' => 'Delivered', 'Pendiente' => 'Pending',
        'Aprobado' => 'Approved', 'Rechazado' => 'Rejected', 'Concluido' => 'Completed',
        'Cancelado' => 'Cancelled', 'Alta' => 'High', 'Media' => 'Medium', 'Baja' => 'Low',
        'Firmada' => 'Signed', 'Enviada' => 'Sent', 'En revisión' => 'Under review',
        'Verde' => 'Green', 'Naranja' => 'Orange', 'Rojo' => 'Red',
        'Tercero' => 'Third party', 'Vivienda' => 'Housing', 'Si' => 'Yes',
        'Fecha Embarque' => 'Shipment date', 'Fecha Descarga' => 'Unloading date',
        'País Origen' => 'Origin country', 'Puerto Carga' => 'Load port',
        'Puerto Descarga' => 'Discharge port', 'Mes reporte' => 'Report month',
        'Valor Factura' => 'Invoice value', 'Factura Número' => 'Invoice number',
        'Código' => 'Code', 'Descripción' => 'Description', 'Cantidad' => 'Quantity',
        'Precio' => 'Price', 'Moneda' => 'Currency', 'Especialista' => 'Specialist',
        'Área' => 'Area', 'Programa' => 'Program', 'Estado' => 'Status',
        'Descendente' => 'Descending', 'Ascendente' => 'Ascending', 'Falling' => 'Descending',
        'sort by' => 'Sort by', 'Ordenar por' => 'Sort by', 'Orden' => 'Order',
        'No. Solicitud:' => 'Request No.:', 'No. Solicitud' => 'Request No.',
        'En ejecución c/C parcial' => 'In progress with partial CC',
        'En cuba, parte emision de la CC' => 'In Cuba, CC issue pending',
        'En cuba, con CC parcial' => 'In Cuba, with partial CC',
        'Citto Marco Firmado' => 'Signed framework contract',
        'Pendiente Comité OSDE' => 'Pending OSDE committee',
        'Pendiente de dictamen' => 'Pending opinion',
        'Pendiente FP' => 'Pending FP',
        'pendiente' => 'pending', 'Sin Contrato' => 'No contract',
        'Aprobado Cte. Cttto. OSDE' => 'Approved by OSDE committee',
        'Aprobado Cte. IMECO' => 'Approved by IMECO committee',
        'Aprobado MICONS' => 'Approved by MICONS',
        'En Gescons' => 'At Gescons', 'En OSDE' => 'At OSDE',
        'No lleva SOE' => 'No SOE', 'Pdtte MICONS' => 'Pending MICONS',
        'Pendiente SOE' => 'Pending SOE', 'Capital de Trabajo' => 'Working capital',
        'MICONS Own Sources' => 'MICONS own sources',
        'Madurez' => 'Maturity', 'a' => 'to', 'Con caducidad' => 'With expiration',
        'Sin caducidad:' => 'Without expiration:', 'Vencidos:' => 'Expired:',
        'Por vencer:' => 'Expiring soon:', 'documentos' => 'documents',
        'Capacidad Líquida' => 'Liquid capacity', 'Capacidad Financiera' => 'Financial capacity',
        'Fondos Propios' => 'Own funds', 'No da Financiamiento' => 'No financing provided',
        'No tiene el Producto' => 'Does not have the product', 'Poca Cantidad' => 'Insufficient quantity',
        'No le Interesa' => 'Not interested', 'Actualizado Jurídico' => 'Legal update',
        'Actualizado SOE' => 'SOE update', 'Actualizado CC' => 'CC update',
        'Actualizado Política' => 'Policy update', 'Con Caducidad' => 'With expiration',
        'Sin Caducidad' => 'Without expiration',
        'ES' => 'ES', 'EN' => 'EN',
        // Revisión profesional de traducciones automáticas.
        'Contenedor estancado' => 'Stalled container',
        'B/L incompletos' => 'Incomplete B/L',
        'Nomenclador Proveedores' => 'Supplier catalog',
        'Nomenclador Clientes' => 'Client catalog',
        'Nomenclador Tipos Productos' => 'Product types',
        'Nomenclador Paises' => 'Countries catalog',
        'Aplicación' => 'Request', 'Aplicaciones' => 'Requests',
        'Estado Proveedor' => 'Supplier status',
        'Vencido?' => 'Expired?', 'Renueva?' => 'Renewed?',
        'En renovacion' => 'Under renewal', 'En renovación' => 'Under renewal',
        'No DITEC' => 'DITEC No.', 'No Registro' => 'Registry No.',
        'Fecha Otorgamiento' => 'Granting date', 'Suministrador' => 'Supplier',
        'Materia' => 'Material', 'Ubicación' => 'Location',
        'El asistente solo lee datos' => 'The assistant only reads data',
        'No crea, edita ni borra información' => 'It does not create, edit or delete information',
        'Todo se ejecuta en este servidor' => 'Everything runs on this server',
        'sin enviar datos a servicios externos' => 'without sending data to external services',
        'Revisión de duplicados con IA' => 'AI duplicate review',
        // Módulos de cumplimiento, compras y gobernanza (tres olas).
        'Cumplimiento comercial' => 'Trade compliance',
        'Clasificación HS, aranceles, costo de importación y cribado de sanciones.' => 'HS classification, duties, landed cost and sanctions screening.',
        'Obligaciones y renovaciones' => 'Obligations and renewals',
        'Responsables, fechas límite, evidencia y renovaciones de contratos.' => 'Owners, due dates, evidence and contract renewals.',
        'Órdenes y facturación' => 'Orders and invoicing',
        'Orden de compra, recepción, matching 2/3 vías y excepciones.' => 'Purchase orders, receiving, 2/3-way matching and exceptions.',
        'Sourcing y adjudicación' => 'Sourcing and award',
        'Eventos RFQ/RFP, ofertas comparables y puntaje de adjudicación.' => 'RFQ/RFP events, comparable bids and award scoring.',
        'Riesgo de proveedores' => 'Supplier risk',
        'Onboarding por niveles, hallazgos y monitoreo continuo.' => 'Tiered onboarding, findings and continuous monitoring.',
        'Flujos de aprobación' => 'Approval workflows',
        'Reglas por umbral, delegaciones, suplentes y escalados.' => 'Threshold rules, delegations, substitutes and escalations.',
        'Gasto por categoría' => 'Spend by category',
        'Taxonomía de gasto, analítica por proveedor y categoría.' => 'Spend taxonomy, supplier and category analytics.',
        'Evaluaciones' => 'Assessments', 'Cribados' => 'Screenings', 'Licencias y permisos' => 'Licenses and permits',
        'Catálogo HS' => 'HS catalog', 'Obligaciones pendientes' => 'Pending obligations', 'Renovaciones' => 'Renewals',
        'Órdenes de compra' => 'Purchase orders', 'Facturas' => 'Invoices',
        'Excepciones de matching' => 'Matching exceptions', 'Eventos' => 'Events',
        'Ofertas evaluadas' => 'Evaluated bids', 'Perfiles' => 'Profiles', 'Hallazgos' => 'Findings',
        'Reglas' => 'Rules', 'Delegaciones' => 'Delegations', 'Tareas' => 'Tasks', 'Taxonomía' => 'Taxonomy',
        'Costo total (CUC)' => 'Total cost (CUC)', 'Decisión' => 'Decision', 'Coincidencia' => 'Match',
        'Código' => 'Code', 'Arancel CUC %' => 'CUC duty %', 'Arancel CUP %' => 'CUP duty %',
        'Fecha límite' => 'Due date', 'Renovación' => 'Renewal', 'Preaviso (días)' => 'Notice (days)',
        'Proveedor ID' => 'Supplier ID', 'Total' => 'Total', 'Valor' => 'Value',
        'Evaluar importación' => 'Assess import', 'Calcular' => 'Calculate', 'Cribar entidad' => 'Screen entity',
        'Cribar' => 'Screen', 'Registrar licencia' => 'Register license', 'Nueva obligación' => 'New obligation',
        'Nueva renovación' => 'New renewal', 'Nueva orden de compra' => 'New purchase order',
        'Crear OC' => 'Create PO', 'Registrar factura' => 'Register invoice', 'Crear' => 'Create',
        'Registrar oferta' => 'Register bid', 'Nuevo evento' => 'New event', 'Adjudicar evento' => 'Award event',
        'Evaluar' => 'Evaluate', 'Registrar proveedor' => 'Register supplier', 'Nuevo hallazgo' => 'New finding',
        'Nueva regla' => 'New rule', 'Delegar aprobaciones' => 'Delegate approvals', 'Crear tarea' => 'Create task',
        'Actualizar agregados' => 'Refresh aggregates', 'Refrescar' => 'Refresh', 'Producto o descripción' => 'Product or description',
        'Código HS (opcional)' => 'HS code (optional)', 'Criterio de origen' => 'Origin criterion',
        'Nombre a cribar' => 'Name to screen', 'ID referencia' => 'Reference ID', 'Entidad' => 'Entity',
        'Vence' => 'Expires', 'Obligación' => 'Obligation', 'Responsable' => 'Owner',
        'Recordatorio (días)' => 'Reminder (days)', 'Contrato ID' => 'Contract ID', 'Fecha renovación' => 'Renewal date',
        'Solicitud ID' => 'Request ID', 'OC ID' => 'PO ID', 'Cantidad' => 'Quantity', 'Precio' => 'Price',
        'Plazo (días)' => 'Lead time (days)', 'Calidad 0-100' => 'Quality 0-100', 'Riesgo 0-100' => 'Risk 0-100',
        'Nivel inicial' => 'Initial level', 'Certificaciones' => 'Certifications', 'Hallazgo' => 'Finding',
        'Valor desde' => 'Value from', 'Aprobador' => 'Approver', 'Orden' => 'Order', 'Activa' => 'Active',
        'Delegado' => 'Delegate', 'Desde' => 'From', 'Hasta' => 'To', 'Año' => 'Year',
        'Sin coincidencias en la lista local.' => 'No matches in the local watchlist.',
        'Sin datos' => 'No data', 'registros' => 'records',
        'IA · Tres Olas' => 'AI · Three Waves',
        'IA — Tres Olas' => 'AI — Three Waves',
        'Agentes IA de las tres olas' => 'AI agents for the three waves',
        'Clasificación aduanera, obligaciones, excepciones, adjudicación, riesgo y gasto, con modelo local y respaldo determinista.' => 'Customs classification, obligations, exceptions, award, risk and spend, using the local model with deterministic fallback.',
        'Evaluaciones sin explicación' => 'Assessments without explanation',
        'Excepciones sin diagnóstico' => 'Exceptions without diagnosis',
        'Hallazgos sin evaluar' => 'Findings not reviewed',
        'Clasificar producto con IA' => 'Classify product with AI',
        'Clasificar y evaluar' => 'Classify and assess',
        'Extraer obligaciones de contrato' => 'Extract contract obligations',
        'Extraer' => 'Extract',
        'Diagnosticar excepción de factura' => 'Diagnose invoice exception',
        'Diagnosticar' => 'Diagnose',
        'Justificar adjudicación' => 'Justify award',
        'Justificar' => 'Justify',
        'Evaluar hallazgo de riesgo' => 'Assess risk finding',
        'Resumen de gasto' => 'Spend summary',
        'Generar' => 'Generate',
        'Resultados de IA' => 'AI results',
        'Sin resultados todavía.' => 'No results yet.',
        'Producto o descripción' => 'Product or description',
        'País de origen' => 'Country of origin',
        'contrato' => 'contract', 'excepción' => 'exception', 'hallazgo' => 'finding', 'evento RFQ' => 'RFQ event',
        'Observabilidad y confiabilidad' => 'Observability and reliability',
        'Métricas de respuesta, uptime, errores, restauraciones y retenciones.' => 'Response metrics, uptime, errors, restore drills and retention.',
        'Indicadores recientes' => 'Recent metrics',
        'Solicitudes lentas / errores' => 'Slow requests / errors',
        'Simulacros de restauración' => 'Restore drills',
        'Retenciones aplicadas' => 'Applied retention',
        'Tipo' => 'Type', 'Valor' => 'Value', 'Fecha' => 'Date',
        'Ruta' => 'Route', 'Estado' => 'Status', 'Ms' => 'Ms',
        'Gestión Avanzada' => 'Advanced Management',
        'Corrección propuesta' => 'Suggested correction',
        'Corrección propuesta: Cliente' => 'Suggested correction: Client',
        'Corrección propuesta: Proveedor' => 'Suggested correction: Supplier',
        'No tiene permiso para acceder a este módulo.' => 'You do not have permission to access this module.',
        'Examinar...' => 'Browse...',
        'Examinar.' => 'Browse.',
        'Examinar' => 'Browse',
        'No se ha seleccionado ningún archivo.' => 'No file selected.',
        'No se han seleccionado archivos.' => 'No files selected.',
        'Seleccionar archivo' => 'Select file',
        'archivo seleccionado' => 'file selected',
        'archivos seleccionados' => 'files selected',
        'Suministros' => 'Supplies',
        'Suministro' => 'Supply',
        'Sin contrato' => 'No contract',
        'seleccionados' => 'selected',
        'seleccionado' => 'selected',
        'Todos los estados' => 'All statuses',
        'Todas las vigencias' => 'All validities',
        'Todos los ámbitos' => 'All scopes',
        'Todos los años' => 'All years',
        'Todos los meses' => 'All months',
        'Aplicar' => 'Apply',
        'Anterior' => 'Previous',
        'Siguiente' => 'Next',
        'Mostrando' => 'Showing',
        'de' => 'of',
        'registro' => 'record',
        'asignado' => 'assigned',
        'Conciliar Catálogos' => 'Reconcile Catalogs',
        'Guardar filtro actual' => 'Save current filter',
        'Nombre del filtro' => 'Filter name',
        'Nota sobre un registro' => 'Note on a record',
        'ID del registro' => 'Record ID',
        'Tabla' => 'Table',
        'Nota' => 'Note',
    ];

    private static function traducible(string $texto): bool
    {
        $t = trim($texto);
        if ($t === '' || mb_strlen($t) < 2 || mb_strlen($t) > 300) return false;
        if (!preg_match('/[a-zA-ZÁÉÍÓÚáéíóúÑñ]/u', $t)) return false;
        if (preg_match('/^[\d\s\.,:%$\/ºª\-]+$/u', $t)) return false;
        return true;
    }

    public static function translateMany(array $textos): array
    {
        $unicos = [];
        foreach ($textos as $t) {
            $t = str_replace(["\r", "\n", "\t"], ' ', trim($t));
            if (self::traducible($t)) $unicos[md5($t)] = $t;
        }
        if (!$unicos) return [];

        $mapa = DB::table('traducciones')->whereIn('hash', array_keys($unicos))->pluck('texto_en', 'hash')->all();
        foreach ($unicos as $hash => $txt) { if (isset(self::OVERRIDES[$txt])) $mapa[$hash] = self::OVERRIDES[$txt]; }
        $pendientes = array_diff_key($unicos, $mapa);

        foreach (array_chunk($pendientes, 15, true) as $grupo) {
            $hashes = array_keys($grupo);
            $textosGrupo = array_values($grupo);
            $traducciones = [];
            $porLote = [];
            foreach ($textosGrupo as $i => $texto) {
                if (isset(self::OVERRIDES[$texto])) $traducciones[$i] = self::OVERRIDES[$texto];
                else $porLote[$i] = $texto;
            }
            if ($porLote) {
                $indices = array_keys($porLote);
                $params = ['client=dict-chrome-ex', 'sl=es', 'tl=en'];
                foreach (array_values($porLote) as $v) $params[] = 'q=' . urlencode($v);
                $url = 'https://clients5.google.com/translate_a/t?' . implode('&', $params);
                $proxy = getenv('https_proxy') ?: getenv('http_proxy') ?: '';
                $ctx = [];
                if ($proxy !== '') {
                    $p = parse_url($proxy);
                    $ctx['http'] = [
                        'proxy' => 'tcp://' . ($p['host'] ?? '192.168.12.22') . ':' . ($p['port'] ?? 8080),
                        'request_fulluri' => true, 'timeout' => 25,
                        'header' => "User-Agent: Mozilla/5.0\r\n",
                    ];
                    $ctx['ssl'] = ['verify_peer' => false, 'verify_peer_name' => false];
                }
                try {
                    $raw = file_get_contents($url, false, $ctx ? stream_context_create($ctx) : null);
                    $json = json_decode($raw, true);
                    if (is_array($json)) {
                        foreach ($indices as $j => $idx) {
                            $traducciones[$idx] = is_string($json[$j] ?? null) ? $json[$j] : $porLote[$idx];
                        }
                    } else {
                        foreach ($indices as $idx) $traducciones[$idx] = $porLote[$idx];
                    }
                } catch (\Throwable $e) {
                    foreach ($indices as $idx) $traducciones[$idx] = $porLote[$idx];
                }
                usleep(120000);
            }
            foreach ($hashes as $i => $hash) {
                $textoEn = $traducciones[$i] ?? $textosGrupo[$i];
                $mapa[$hash] = $textoEn;
                DB::table('traducciones')->updateOrInsert(['hash' => $hash], [
                    'texto_es' => $textosGrupo[$i], 'texto_en' => $textoEn,
                    'created_at' => now(), 'updated_at' => now(),
                ]);
            }
        }
        return $mapa;
    }
}
