<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\{AduanaBillOfLading, AduanaContenedor, AduanaNaviera, AduanaPuertoCarga, Area};
use App\Support\AduanaCatalog;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ImportC2026Data extends Command
{
    protected $signature = 'logistica:import-c2026 {file?}';
    protected $description = 'Importa datos completos desde C2026.xlsx y actualiza tablas auxiliares';

    /**
     * Valores que aparecen en `numero` cuando la fila es de cabecera.
     * Comparación en mayúsculas y sin espacios.
     */
    private const HEADER_NUMERO_MARKERS = [
        'B/L', 'BL', 'Nº', 'NO.', 'NO', 'NUMERO', 'NÚMERO',
        'NUMERO BL', 'NÚMERO BL', 'NUMERO B/L', 'NÚMERO B/L',
    ];

    /**
     * Valores que, si aparecen repetidos en las columnas "de etiqueta" del
     * Excel, delatan una fila de cabecera.
     */
    private const HEADER_CELL_MARKERS = [
        'MES', 'MES REPORTE',
        'C-B/L', 'C-BL', 'C/BL',
        'PUERTO DE CARGA', 'PUERTO DESCARGA', 'PAIS', 'PAÍS',
        'PAIS ORIGEN', 'PAÍS ORIGEN',
        'ESPECIALISTA', 'PRODUCTO', 'MONEDA',
    ];

    public function handle()
    {
        $filePath = $this->argument('file') ?? storage_path('app/imports/C2026.xlsx');
        if (!file_exists($filePath)) {
            $this->error("Archivo no encontrado en: $filePath");
            return self::FAILURE;
        }

        $this->info('📦 Iniciando importación de C2026.xlsx...');
        $rows = Excel::toCollection(null, $filePath)->first();
        $rows->shift(); // quitar cabecera "de arriba" (título)

        // Colecciones para valores únicos
        $navierasSet = [];
        $puertosSet = [];
        $paisesSet = [];
        $productosSet = [];
        $clientesSet = [];
        $proveedoresSet = [];

        // Primera pasada: extraer valores únicos (saltando cabeceras)
        foreach ($rows as $row) {
            if ($this->isHeaderRow($row)) {
                continue;
            }

            $naviera = trim($row[11] ?? '');
            if ($naviera) $navierasSet[] = $naviera;

            $puerto = trim($row[12] ?? '');
            if ($puerto) $puertosSet[] = $puerto;

            $pais = trim($row[13] ?? '');
            if ($pais) $paisesSet[] = $pais;

            $producto = trim($row[38] ?? '');
            if ($producto) $productosSet[] = $producto;

            $cliente = trim($row[35] ?? '');
            if ($cliente) $clientesSet[] = $cliente;

            $proveedor = trim($row[39] ?? '');
            if ($proveedor) $proveedoresSet[] = $proveedor;
        }

        // Insertar valores únicos en las tablas auxiliares
        $this->insertUnique('aduana_navieras', 'nombre', $navierasSet);
        $this->insertUnique('aduana_puertos_carga', 'nombre', $puertosSet);
        // Clientes, proveedores, paises y productos se gestionan en los nomencladores del sistema.
        foreach ([
            'paises'      => $paisesSet,
            'productos'   => $productosSet,
            'clientes'    => $clientesSet,
            'proveedores' => $proveedoresSet,
        ] as $catalog => $names) {
            foreach (array_unique($names) as $name) {
                AduanaCatalog::idFor($catalog, $name);
            }
        }

        $this->info('✅ Tablas auxiliares actualizadas.');

        // Importar BillOfLading y Contenedores
        $defaultArea = Area::first();
        $defaultUserId = 0;

        $bar = $this->output->createProgressBar($rows->count());
        $bar->start();

        $skippedHeaders = 0; $skippedShort = 0; $failed = 0;
        $createdBL = 0; $updatedBL = 0; $createdCont = 0; $updatedCont = 0; $omittedDuplicate = 0;
        $erroresDetalle = []; $seenBL = []; $seenCont = [];

        foreach ($rows as $index => $row) {
            // 1) Saltar cabeceras explícitamente.
            if ($this->isHeaderRow($row)) {
                $skippedHeaders++;
                $bar->advance();
                continue;
            }

            $blNumero = trim((string) ($row[1] ?? ''));

            // 2) Saltar numero vacío o demasiado corto.
            if ($blNumero === '' || strlen($blNumero) < 3) {
                $skippedShort++;
                $bar->advance();
                continue;
            }

            // 3) Cada fila va aislada: si una falla, no tumba la importación.
            try {
                $clienteNombre = trim($row[35] ?? '');
                $proveedorNombre = trim($row[39] ?? '');

                $clienteId = $clienteNombre !== '' ? AduanaCatalog::idFor('clientes', $clienteNombre) : null;
                $proveedorId = $proveedorNombre !== '' ? AduanaCatalog::idFor('proveedores', $proveedorNombre) : null;

                $docVua = trim($row[31] ?? '');

                $blKey = mb_strtolower($blNumero);
                $blExists = AduanaBillOfLading::where('numero', $blNumero)->exists();
                $isDupBlInFile = isset($seenBL[$blKey]);
                $seenBL[$blKey] = true;
                $blPayload = [
                        'mes_reporte'         => trim($row[0] ?? ''),
                        'c_bl'                => $row[2] ?? null,
                        'naviera'             => trim($row[11] ?? ''),
                        'puerto_carga'        => trim($row[12] ?? ''),
                        'pais_origen'         => AduanaCatalog::canonical('paises', trim($row[13] ?? '')),
                        'puerto_descarga'     => trim($row[14] ?? 'MARIEL'),
                        'fecha_embarque'      => $this->parseDate($row[15] ?? null),
                        'fecha_descarga'      => $this->parseDate($row[16] ?? null),
                        'c_b'                 => $row[17] ?? null,
                        'd_dev'               => $this->parseDate($row[19] ?? null),
                        'd_rect'              => $this->parseDate($row[20] ?? null),
                        'p_aduana'            => $this->parseDate($row[21] ?? null),
                        'prestacion'          => $row[22] ?? null,
                        'lev'                 => $this->parseDate($row[23] ?? null),
                        'fecha_entreguese'    => $this->parseDate($row[24] ?? null),
                        'fecha_habilitado'    => $this->parseDate($row[25] ?? null),
                        'servicios'           => is_numeric($row[26]) ? $row[26] : 0,
                        'arancel'             => is_numeric($row[27]) ? $row[27] : 0,
                        'arancel_usd'         => is_numeric($row[28]) ? $row[28] : 0,
                        'registro_vua_numero' => $row[29] ?? null,
                        'fecha_registro_vua'  => $this->parseDate($row[30] ?? null),
                        'documentos_vua'      => $docVua,
                        'cliente_id'          => $clienteId,
                        'proveedor_id'        => $proveedorId,
                        'programa'            => trim($row[36] ?? ''),
                        'especialista'        => trim($row[37] ?? ''),
                        'producto'            => AduanaCatalog::canonical('productos', trim($row[38] ?? '')),
                        'factura_numero'      => $row[40] ?? null,
                        'valor_factura'       => is_numeric($row[41]) ? $row[41] : 0,
                        'moneda'              => trim($row[42] ?? 'USD'),
                        'contrato'            => $row[43] ?? null,
                        'transitaria'         => $row[44] ?? null,
                        'observaciones'       => $row[46] ?? null,
                        'area_id'             => $defaultArea?->{'Id Area'},
                        'user_id'             => $defaultUserId,
                    ];
                AduanaBillOfLading::updateOrCreate(['numero' => $blNumero], $blPayload);
                if ($isDupBlInFile) { $omittedDuplicate++; }
                elseif ($blExists) { $updatedBL++; }
                else { $createdBL++; }

                $contNumero = trim((string) ($row[3] ?? ''));
                if ($contNumero !== '' && strlen($contNumero) > 3) {
                    $bl = AduanaBillOfLading::where('numero', $blNumero)->first();

                    $fechaExtraccion = $this->parseDate($row[33] ?? null);
                    $fechaLev        = $this->parseDate($row[23] ?? null);
                    $fechaPAduana    = $this->parseDate($row[21] ?? null);

                    $estado = 'EN_TRANSITO';
                    if ($fechaExtraccion) {
                        $estado = 'EXTRAIDO';
                    } elseif ($fechaLev) {
                        $estado = 'HABILITADO';
                    } elseif ($fechaPAduana) {
                        $estado = 'EN_AFORO';
                    }

                    $contKey = mb_strtolower($contNumero).'|'.mb_strtolower($blNumero);
                    $contExists = AduanaContenedor::where('numero', $contNumero)->exists();
                    $isDupCont = isset($seenCont[$contKey]);
                    $seenCont[$contKey] = true;
                    AduanaContenedor::updateOrCreate(
                        ['numero' => $contNumero],
                        [
                            'tipo'                   => str_contains(strtoupper($row[6] ?? ''), 'HC')
                                ? 'HC'
                                : (str_contains(strtoupper($row[6] ?? ''), 'RF') ? 'RF' : 'DV'),
                            'cubicaje'               => is_numeric($row[5]) ? $row[5] : 0,
                            'peso'                   => is_numeric($row[10]) ? $row[10] : 0,
                            'c_c'                    => $row[4] ?? null,
                            'fecha_arribo'           => $this->parseDate($row[18] ?? null),
                            'fecha_recepcion_doc'    => $this->parseDate($row[21] ?? null),
                            'fecha_entrega_cliente'  => $this->parseDate($row[32] ?? null),
                            'fecha_extraccion'       => $fechaExtraccion,
                            'fecha_devolucion_vacio' => $this->parseDate($row[34] ?? null),
                            'estado'                 => $estado,
                            'bill_of_lading_id'      => $bl?->id,
                            'area_id'                => $defaultArea?->{'Id Area'},
                            'user_id'                => $defaultUserId,
                        ]
                    );
                    if ($isDupCont) { $omittedDuplicate++; }
                    elseif ($contExists) { $updatedCont++; }
                    else { $createdCont++; }
                }
            } catch (\Throwable $e) {
                $failed++;
                $erroresDetalle[] = sprintf(
                    "Fila #%d  B/L=%s  Cont=%s\n  → %s",
                    $index,
                    $blNumero ?: '(vacío)',
                    trim((string) ($row[3] ?? '')) ?: '(vacío)',
                    $e->getMessage()
                );
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);

        $total = max(0, $rows->count());
        $report = [
            'tipo'=>'c2026_logistica_excel','archivo'=>basename($filePath),
            'total'=>$total,'importados'=>($createdBL+$updatedBL+$createdCont+$updatedCont),
            'omitidos'=>($skippedHeaders+$skippedShort+$omittedDuplicate),'errores'=>$failed,
            'detalle'=>json_encode([
                'created_bl'=>$createdBL,'updated_bl'=>$updatedBL,'created_contenedor'=>$createdCont,'updated_contenedor'=>$updatedCont,
                'skipped_headers'=>$skippedHeaders,'skipped_short'=>$skippedShort,'duplicate_in_file'=>$omittedDuplicate,
                'errors'=>array_slice($erroresDetalle,0,200),
            ], JSON_UNESCAPED_UNICODE),
            'usuario'=>'sistema','created_at'=>now(),'updated_at'=>now(),
        ];
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('scci_import_reports')) {
                \Illuminate\Support\Facades\DB::table('scci_import_reports')->insert($report);
            }
            \App\Services\AuditService::log('import_c2026','logistica_excel',null,null,$report);
        } catch (\Throwable $e) {}

        $this->info('Importacion finalizada.');
        $this->line("   BL creados: {$createdBL} | BL actualizados: {$updatedBL}");
        $this->line("   Contenedores creados: {$createdCont} | actualizados: {$updatedCont}");
        $this->line("   Omitidos/duplicados/cabeceras: ".($skippedHeaders+$skippedShort+$omittedDuplicate));
        $this->line("   Errores: {$failed}");

        if (!empty($erroresDetalle)) {
            $this->newLine();
            $this->warn('Detalle de errores:');
            foreach (array_slice($erroresDetalle,0,30) as $err) { $this->line($err); $this->newLine(); }
        }

        return self::SUCCESS;
    }

    /**
     * Detecta si una fila es de cabecera (no debe procesarse como dato).
     */
    private function isHeaderRow($row): bool
    {
        $numero = strtoupper(trim((string) ($row[1] ?? '')));

        // Numero vacío → no es dato (probablemente cabecera o fila en blanco).
        if ($numero === '') {
            return true;
        }

        // Marcadores explícitos en `numero`.
        if (in_array($numero, self::HEADER_NUMERO_MARKERS, true)) {
            return true;
        }

        // Si varias columnas "etiqueta" traen texto de cabecera repetido.
        $candidates = [
            strtoupper(trim((string) ($row[0]  ?? ''))),
            strtoupper(trim((string) ($row[2]  ?? ''))),
            strtoupper(trim((string) ($row[12] ?? ''))),
            strtoupper(trim((string) ($row[13] ?? ''))),
        ];

        $matches = 0;
        foreach ($candidates as $c) {
            if ($c !== '' && in_array($c, self::HEADER_CELL_MARKERS, true)) {
                $matches++;
            }
        }

        return $matches >= 2;
    }

    private function insertUnique(string $table, string $column, array $values, array $extra = [])
    {
        $values = array_unique(array_filter($values));
        foreach ($values as $value) {
            DB::table($table)->updateOrInsert(
                [$column => $value],
                array_merge([$column => $value], $extra, ['created_at' => now(), 'updated_at' => now()])
            );
        }
    }

    private function parseDate($value)
    {
        if (is_null($value) || trim((string) $value) === '') {
            return null;
        }
        if ($value instanceof \DateTimeInterface) {
            return $value;
        }
        if (is_numeric($value)) {
            try {
                return \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value);
            } catch (\Exception $e) {
                return null;
            }
        }
        $value = trim((string) $value);
        if (preg_match('/^(\d{4})(\d{2})(\d{2})$/', $value, $matches)) {
            $value = $matches[1] . '-' . $matches[2] . '-' . $matches[3];
        }
        try {
            return Carbon::parse(str_replace('/', '-', $value));
        } catch (\Exception $e) {
            return null;
        }
    }
}