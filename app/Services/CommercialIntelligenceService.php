<?php

namespace App\Services;

use App\Models\Solicitud;
use App\Models\Contrato;
use App\Models\Provider;
use App\Models\ProveedorSalirMercado;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class CommercialIntelligenceService
{
    protected int $ttl = 600; // 10 minutos de caché

    public function getKPIs(): array
    {
        return Cache::remember('scci.kpis_v2', $this->ttl, function () {
            return [
                'indicators_generated_pct'   => $this->calcIndicatorsGeneratedPct(),
                'decisions_supported_pct'    => $this->calcDecisionsSupportedPct(),
                'demand_forecast_accuracy'   => $this->calcDemandForecastAccuracy(),
                'price_forecast_accuracy'    => $this->calcPriceForecastAccuracy(),
                'recent_solicitudes'         => $this->safeCount(fn () => Solicitud::where('Fecha Solicitud', '>=', now()->subMonths(3))->count()),
                'recent_market_exits'        => $this->safeCount(fn () => ProveedorSalirMercado::where('Momento', '>=', now()->subMonths(3))->count()),
                'active_providers'           => $this->safeCount(fn () => Provider::where('Activo', 1)->count()),
                'total_solicitudes'          => $this->safeCount(fn () => Solicitud::count()),
                'total_contratos'            => $this->safeCount(fn () => Contrato::count()),
                'total_bl'                   => $this->safeCount(fn () => DB::table('aduana_bills_of_lading')->whereNull('deleted_at')->count()),
                'total_contenedores'         => $this->safeCount(fn () => DB::table('aduana_contenedores')->whereNull('deleted_at')->count()),
                'generated_at'               => now()->toIso8601String(),
            ];
        });
    }

    public function calcIndicatorsGeneratedPct(): float
    {
        $total = 12;
        $generated = 0;

        $checks = [
            fn () => Solicitud::where('Fecha Solicitud', '>=', now()->subYear())->exists(),
            fn () => ProveedorSalirMercado::where('Momento', '>=', now()->subYear())->exists(),
            fn () => Provider::where('Activo', 1)->exists(),
            fn () => $this->contratoValueColumnExists(),
            fn () => $this->resolveTable(['Descripcion Solicitud', 'Descripcion_Solicitud', 'DescripcionSolicitud', 'DescripcionSolicitudes']) !== null,
            fn () => $this->resolveTable(['Embarques', 'Embarque']) !== null,
            fn () => $this->resolveTable(['Datos SOE', 'Datos_SOE', 'DatosSOE']) !== null,
            fn () => $this->resolveTable(['Nomenclador Proveedores', 'Nomenclador_Proveedores', 'NomencladorProveedores']) !== null,
            fn () => Contrato::where('Concluido', 1)->exists(),
            fn () => Solicitud::where('Cancelada', 1)->exists(),
            fn () => $this->resolveTable(['Solicitudes Proveedores', 'Solicitudes_Proveedores', 'SolicitudesProveedores']) !== null,
            fn () => $this->resolveTable(['Nomenclador Clientes', 'Nomenclador_Clientes', 'NomencladorClientes']) !== null,
        ];

        foreach ($checks as $fn) {
            try {
                if ($fn()) $generated++;
            } catch (\Throwable $e) {
                // silencioso, como estaba
            }
        }

        return $total > 0 ? round(($generated / $total) * 100, 1) : 0.0;
    }

    public function calcDecisionsSupportedPct(): float
    {
        try {
            $totalSolicitudes = Solicitud::where('Fecha Solicitud', '>=', now()->subYear())->count();
            $provTable = $this->resolveTable(['Solicitudes Proveedores', 'Solicitudes_Proveedores', 'SolicitudesProveedores']);
            $conProveedorSel = 0;
            if ($provTable) {
                $idSolCol = $this->resolveColumn($provTable, ['Id Solicitud', 'Id_Solicitud', 'IDSolicitud', 'SolicitudId'])
                    ?? 'Id Solicitud';
                $selCol = $this->resolveColumn($provTable, ['Selecionado', 'Seleccionado', 'Selecionado_', 'Selected'])
                    ?? 'Selecionado';
                $conProveedorSel = DB::table($provTable)->where($selCol, 1)->distinct($idSolCol)->count($idSolCol);
            }
            $pctSol = $totalSolicitudes > 0 ? ($conProveedorSel / $totalSolicitudes) : 0;

            $totalSalidas = ProveedorSalirMercado::where('Momento', '>=', now()->subYear())->count();
            $salidasValidas = ProveedorSalirMercado::where('Momento', '>=', now()->subYear())->whereNotNull('Proveedor')->count();
            $pctSalidas = $totalSalidas > 0 ? ($salidasValidas / $totalSalidas) : 0;

            return round((($pctSol + $pctSalidas) / 2) * 100, 1);
        } catch (\Throwable $e) {
            return 0.0;
        }
    }

    public function calcDemandForecastAccuracy(): float
    {
        try {
            $history = $this->getSolicitudesPorMes(18);
            return $this->backtestAccuracy($history);
        } catch (\Throwable $e) {
            return 0.0;
        }
    }

    public function calcPriceForecastAccuracy(): float
    {
        try {
            $history = $this->getContratosValorPorMes(18);
            return $this->backtestAccuracy($history);
        } catch (\Throwable $e) {
            return 0.0;
        }
    }

    public function getDemandForecast(int $monthsAhead = 3): array
    {
        return Cache::remember("scci.demand_v2.{$monthsAhead}", $this->ttl, function () use ($monthsAhead) {
            $history = $this->getSolicitudesPorMes(24);

            if (empty($history)) {
                return ['history' => [], 'forecast' => [], 'insufficient_data' => true];
            }

            $forecast = [];
            $working  = $history;

            for ($i = 1; $i <= $monthsAhead; $i++) {
                $next       = $this->linearPredictNext($working);
                $lastPeriod = end($working)['period'];
                $period     = Carbon::parse($lastPeriod . '-01')->addMonth()->format('Y-m');
                $forecast[] = ['period' => $period, 'value' => round($next, 0)];
                $working[]  = ['period' => $period, 'total' => $next];
            }

            return [
                'history'           => $history,
                'forecast'          => $forecast,
                'insufficient_data' => count($history) < 3,
            ];
        });
    }

    public function getPriceForecast(int $monthsAhead = 3): array
    {
        return Cache::remember("scci.price_v2.{$monthsAhead}", $this->ttl, function () use ($monthsAhead) {
            $history = $this->getContratosValorPorMes(24);

            if (empty($history)) {
                return ['history' => [], 'forecast' => [], 'insufficient_data' => true];
            }

            $forecast = [];
            $working  = $history;

            for ($i = 1; $i <= $monthsAhead; $i++) {
                $next       = $this->linearPredictNext($working);
                $lastPeriod = end($working)['period'];
                $period     = Carbon::parse($lastPeriod . '-01')->addMonth()->format('Y-m');
                $forecast[] = ['period' => $period, 'value' => round($next, 2)];
                $working[]  = ['period' => $period, 'total' => $next];
            }

            return [
                'history'           => $history,
                'forecast'          => $forecast,
                'insufficient_data' => count($history) < 3,
            ];
        });
    }

    public function getCrossSellMatrix(int $topN = 10): array
    {
        return Cache::remember("scci.crosssell_v2.{$topN}", $this->ttl, function () use ($topN) {
            try {
                $solTable  = (new Solicitud)->getTable();
                $descTable = $this->resolveTable([
                    'Descripcion Solicitud', 'Descripcion_Solicitud',
                    'DescripcionSolicitud',  'DescripcionSolicitudes',
                    'DescripcionSolicitudDetalle',
                ]);

                if (!$descTable) {
                    Log::warning('getCrossSellMatrix: descripcion table not found');
                    return [];
                }

                $solIdCol  = $this->resolveColumn($solTable,  ['Id Solicitud', 'Id_Solicitud', 'IDSolicitud', 'SolicitudId'])  ?? 'Id Solicitud';
                $cliCol    = $this->resolveColumn($solTable,  ['Id Cliente', 'Id_Cliente', 'IDCliente', 'ClienteId'])           ?? 'Id Cliente';
                $dateCol   = $this->resolveColumn($solTable,  ['Fecha Solicitud', 'Fecha_Solicitud', 'FechaSolicitud'])         ?? 'Fecha Solicitud';
                $descIdCol = $this->resolveColumn($descTable, ['Id Solicitud', 'Id_Solicitud', 'IDSolicitud', 'SolicitudId'])  ?? 'Id Solicitud';
                $prodCol   = $this->resolveColumn($descTable, ['Producto', 'Nombre Producto', 'NombreProducto', 'Product'])    ?? 'Producto';

                $consultar = function ($desde = null) use (
                    $solTable, $descTable, $solIdCol, $cliCol, $dateCol, $descIdCol, $prodCol
                ) {
                    $q = DB::table($solTable)
                        ->join($descTable, "{$solTable}.{$solIdCol}", '=', "{$descTable}.{$descIdCol}")
                        ->whereNotNull("{$solTable}.{$cliCol}")
                        ->whereNotNull("{$descTable}.{$prodCol}")
                        ->select(
                            "{$solTable}.{$cliCol} as cliente_id",
                            "{$descTable}.{$prodCol} as producto",
                            DB::raw('COUNT(*) as qty')
                        )
                        ->groupBy("{$solTable}.{$cliCol}", "{$descTable}.{$prodCol}")
                        ->limit(20000);
                    if ($desde) {
                        $q->where("{$solTable}.{$dateCol}", '>=', $desde);
                    }
                    return $q->get();
                };

                // El detalle de solicitudes puede estar desactualizado respecto a
                // las solicitudes (en producción llega hasta 2017). Si la ventana
                // reciente no tiene filas, se usa todo el histórico disponible.
                $rows = $consultar(now()->subMonths(18));
                if ($rows->isEmpty()) {
                    $rows = $consultar();
                }

                // Top 40 productos por cliente y tope global de pares para evitar
                // un crecimiento O(n^2) que agotaba la memoria (1 GB) en producción.
                $byCliente = $rows->groupBy('cliente_id')->map(function ($items) {
                    return $items->sortByDesc('qty')->pluck('producto')->unique()->values()->take(40)->all();
                })->filter(fn ($arr) => count($arr) >= 2);

                $pairs = [];
                foreach ($byCliente as $productos) {
                    $n = count($productos);
                    for ($i = 0; $i < $n; $i++) {
                        for ($j = $i + 1; $j < $n; $j++) {
                            $a = (string) $productos[$i];
                            $b = (string) $productos[$j];
                            $key = $a < $b ? "{$a}||{$b}" : "{$b}||{$a}";
                            $pairs[$key] = ($pairs[$key] ?? 0) + 1;
                        }
                    }
                    if (count($pairs) >= 20000) {
                        break;
                    }
                }

                arsort($pairs);
                $result = [];
                foreach (array_slice($pairs, 0, $topN, true) as $key => $count) {
                    [$a, $b] = explode('||', $key, 2);
                    $result[] = ['product_a' => $a, 'product_b' => $b, 'count' => $count];
                }
                return $result;
            } catch (\Throwable $e) {
                Log::warning('getCrossSellMatrix failed', [
                    'message' => $e->getMessage(),
                    'sql'     => $e instanceof \Illuminate\Database\QueryException ? $e->getSql() : null,
                ]);
                return [];
            }
        });
    }

    public function getTrends(): array
    {
        return Cache::remember('scci.trends_v2', $this->ttl, function () {
            $sol     = $this->getSolicitudesPorMes(6);
            $salidas = $this->getSalidasMercadoPorMes(6);

            $avgTicket = 0.0;
            try {
                $valueCol = $this->resolveContratoValueColumn();
                if ($valueCol) {
                    $table = (new Contrato)->getTable();
                    $avg   = DB::table($table)->where($valueCol, '>', 0)->avg($valueCol);
                    $avgTicket = round((float) ($avg ?? 0), 2);
                }
            } catch (\Throwable $e) {
                Log::warning('getTrends: avg failed', ['message' => $e->getMessage()]);
            }

            return [
                'solicitudes'     => $this->detectTrendDirection($sol),
                'salidas_mercado' => $this->detectTrendDirection($salidas),
                'avg_ticket'      => $avgTicket,
            ];
        });
    }

    // ---------------------------------------------------------------------
    // HELPERS DE CONSULTA (con resolución dinámica de tabla/columna)
    // ---------------------------------------------------------------------

    protected function safeCount(callable $fn): int
    {
        try {
            return (int) $fn();
        } catch (\Throwable $e) {
            return 0;
        }
    }

    protected function backtestAccuracy(array $history): float
    {
        if (count($history) < 6) return 0.0;

        $errors = [];
        for ($i = 3; $i < count($history) - 1; $i++) {
            $train     = array_slice($history, 0, $i + 1);
            $predicted = $this->linearPredictNext($train);
            $actual    = (float) ($history[$i + 1]['total'] ?? 0);
            if ($actual > 0) {
                $errors[] = abs(($actual - $predicted) / $actual);
            }
        }

        if (empty($errors)) return 0.0;

        $mape = array_sum($errors) / count($errors);
        return round(max(0, (1 - $mape)) * 100, 1);
    }

    /**
     * Devuelve el nombre real de la primera tabla candidata que existe.
     */
    protected function resolveTable(array $candidates): ?string
    {
        $cacheKey = 'scci.tbl.' . md5(implode(',', $candidates));

        return Cache::rememberForever($cacheKey, function () use ($candidates) {
            try {
                $tables = DB::table('information_schema.tables')
                    ->where('table_schema', DB::getDatabaseName())
                    ->pluck('table_name')
                    ->all();

                $map = [];
                foreach ($tables as $t) {
                    $map[strtolower($t)] = $t;
                }

                foreach ($candidates as $cand) {
                    $key = strtolower($cand);
                    if (isset($map[$key])) return $map[$key];
                }

                Log::warning('resolveTable: no candidate matched', [
                    'candidates' => $candidates,
                    'available'  => $tables,
                ]);
                return null;
            } catch (\Throwable $e) {
                Log::warning('resolveTable failed', ['message' => $e->getMessage()]);
                return null;
            }
        });
    }

    /**
     * Devuelve el nombre real de la primera columna candidata que existe en $table.
     */
    protected function resolveColumn(string $table, array $candidates): ?string
    {
        $cacheKey = 'scci.col.' . md5($table . '|' . implode(',', $candidates));

        return Cache::rememberForever($cacheKey, function () use ($table, $candidates) {
            try {
                $cols = DB::table('information_schema.columns')
                    ->where('table_schema', DB::getDatabaseName())
                    ->whereRaw('LOWER(table_name) = ?', [strtolower($table)])
                    ->pluck('column_name')
                    ->all();

                $map = [];
                foreach ($cols as $c) {
                    $map[strtolower($c)] = $c;
                }

                foreach ($candidates as $cand) {
                    $key = strtolower($cand);
                    if (isset($map[$key])) return $map[$key];
                }

                Log::warning('resolveColumn: no candidate matched', [
                    'table'      => $table,
                    'candidates' => $candidates,
                    'available'  => $cols,
                ]);
                return null;
            } catch (\Throwable $e) {
                Log::warning('resolveColumn failed', ['message' => $e->getMessage()]);
                return null;
            }
        });
    }

    protected function resolveContratoValueColumn(): ?string
    {
        return $this->resolveColumn((new Contrato)->getTable(), [
            'Valor Ctto CUC', 'Valor Contrato CUC', 'Valor Ctto',
            'Valor CUC', 'Importe', 'Monto', 'Valor',
        ]);
    }

    protected function resolveContratoDateColumn(): ?string
    {
        return $this->resolveColumn((new Contrato)->getTable(), [
            'Fecha Ctto', 'Fecha Contrato', 'Fecha Ctto.', 'Fecha Contratacion',
            'Fecha de Contrato', 'Fecha',
        ]);
    }

    protected function contratoValueColumnExists(): bool
    {
        $col = $this->resolveContratoValueColumn();
        if (!$col) return false;
        $table = (new Contrato)->getTable();
        return DB::table($table)->where($col, '>', 0)->exists();
    }

    // ---------------------------------------------------------------------
    // SERIES MENSUALES
    // ---------------------------------------------------------------------

    protected function getSolicitudesPorMes(int $limit): array
    {
        try {
            $table   = (new Solicitud)->getTable();
            $dateCol = $this->resolveColumn($table, ['Fecha Solicitud', 'Fecha_Solicitud', 'FechaSolicitud']) ?? 'Fecha Solicitud';

            $rows = DB::table($table)
                ->select(
                    DB::raw("DATE_FORMAT(`{$dateCol}`, '%Y-%m') as period"),
                    DB::raw('COUNT(*) as total')
                )
                ->whereNotNull($dateCol)
                ->where($dateCol, '>=', now()->subYears(2))
                ->groupBy('period')
                ->orderBy('period', 'desc')
                ->limit($limit)
                ->get();

            return $rows->reverse()->values()
                ->map(fn ($r) => ['period' => $r->period, 'total' => (float) $r->total])
                ->all();
        } catch (\Throwable $e) {
            Log::warning('getSolicitudesPorMes failed', ['message' => $e->getMessage()]);
            return [];
        }
    }

    protected function getContratosValorPorMes(int $limit): array
    {
        $normalizar = fn ($rows) => $rows->reverse()->values()
            ->map(fn ($r) => ['period' => $r->period, 'total' => (float) $r->total])
            ->all();

        // 1) Contratos con fecha y valor propios. En la BD real `firma_fecha`
        // está vacía, así que esta fuente suele quedar sin filas.
        try {
            $table    = (new Contrato)->getTable();
            $dateCol  = $this->resolveContratoDateColumn();
            $valueCol = $this->resolveContratoValueColumn();
            if ($dateCol && $valueCol) {
                foreach ([now()->subYears(2), null] as $desde) {
                    $q = DB::table($table)
                        ->select(
                            DB::raw("DATE_FORMAT(`{$dateCol}`, '%Y-%m') as period"),
                            DB::raw("AVG(`{$valueCol}`) as total")
                        )
                        ->whereNotNull($dateCol)
                        ->where($valueCol, '>', 0)
                        ->groupBy('period')
                        ->orderBy('period', 'desc')
                        ->limit($limit);
                    if ($desde) $q->where($dateCol, '>=', $desde);
                    $rows = $q->get();
                    if ($rows->isNotEmpty()) return $normalizar($rows);
                }
            }
        } catch (\Throwable $e) {
            Log::warning('getContratosValorPorMes: Contratos', ['message' => $e->getMessage()]);
        }

        // 2) Valor real de las solicitudes vinculadas a contratos (sol ctto).
        try {
            $solTable = (new Solicitud)->getTable();
            $fecha    = "`{$solTable}`.`Fecha Solicitud`";
            $valor    = '`sol ctto`.`Valor Real Sol`';
            foreach ([now()->subYears(2), null] as $desde) {
                $q = DB::table('sol ctto')
                    ->join($solTable, '`sol ctto`.`Id Solicitud`', '=', "`{$solTable}`.`Id Solicitud`")
                    ->select(
                        DB::raw("DATE_FORMAT({$fecha}, '%Y-%m') as period"),
                        DB::raw("AVG({$valor}) as total")
                    )
                    ->whereRaw("{$fecha} IS NOT NULL")
                    ->whereRaw("{$valor} > 0")
                    ->groupBy('period')
                    ->orderBy('period', 'desc')
                    ->limit($limit);
                if ($desde) $q->whereRaw("{$fecha} >= ?", [$desde->toDateTimeString()]);
                $rows = $q->get();
                if ($rows->isNotEmpty()) return $normalizar($rows);
            }
        } catch (\Throwable $e) {
            Log::warning('getContratosValorPorMes: sol ctto', ['message' => $e->getMessage()]);
        }

        // 3) Último recurso: valor de contrato por fecha de comité (Datos SOE).
        try {
            $rows = DB::table('Datos SOE')
                ->select(
                    DB::raw("DATE_FORMAT(`Fecha Comite`, '%Y-%m') as period"),
                    DB::raw('AVG(`Valor Ctto CUC`) as total')
                )
                ->whereNotNull('Fecha Comite')
                ->where('Valor Ctto CUC', '>', 0)
                ->groupBy('period')
                ->orderBy('period', 'desc')
                ->limit($limit)
                ->get();
            if ($rows->isNotEmpty()) return $normalizar($rows);
        } catch (\Throwable $e) {
            Log::warning('getContratosValorPorMes: Datos SOE', ['message' => $e->getMessage()]);
        }

        return [];
    }

    protected function getSalidasMercadoPorMes(int $limit): array
    {
        try {
            $table   = (new ProveedorSalirMercado)->getTable();
            $dateCol = $this->resolveColumn($table, ['Momento', 'Fecha', 'Fecha Momento', 'Fecha_Momento']) ?? 'Momento';

            $rows = DB::table($table)
                ->select(
                    DB::raw("DATE_FORMAT(`{$dateCol}`, '%Y-%m') as period"),
                    DB::raw('COUNT(*) as total')
                )
                ->whereNotNull($dateCol)
                ->where($dateCol, '>=', now()->subYears(2))
                ->groupBy('period')
                ->orderBy('period', 'desc')
                ->limit($limit)
                ->get();

            return $rows->reverse()->values()
                ->map(fn ($r) => ['period' => $r->period, 'total' => (float) $r->total])
                ->all();
        } catch (\Throwable $e) {
            Log::warning('getSalidasMercadoPorMes failed', ['message' => $e->getMessage()]);
            return [];
        }
    }

    // ---------------------------------------------------------------------
    // PREDICCIÓN / TENDENCIA
    // ---------------------------------------------------------------------

    protected function linearPredictNext(array $series): float
    {
        $n = count($series);
        if ($n === 0) return 0;
        if ($n === 1) return (float) ($series[0]['total'] ?? 0);

        $sumX = $sumY = $sumXY = $sumXX = 0;
        foreach ($series as $i => $point) {
            $x = $i + 1;
            $y = (float) ($point['total'] ?? 0);
            $sumX  += $x;
            $sumY  += $y;
            $sumXY += $x * $y;
            $sumXX += $x * $x;
        }

        $denom = ($n * $sumXX) - ($sumX * $sumX);
        if ($denom == 0) return $sumY / $n;

        $b = (($n * $sumXY) - ($sumX * $sumY)) / $denom;
        $a = ($sumY - $b * $sumX) / $n;

        return max(0, $a + $b * ($n + 1));
    }

    protected function detectTrendDirection(array $series): string
    {
        $n = count($series);
        if ($n < 3) return 'insuficiente';

        $half  = (int) ($n / 2);
        $first = array_sum(array_map(fn ($p) => (float) $p['total'], array_slice($series, 0, $half)));
        $last  = array_sum(array_map(fn ($p) => (float) $p['total'], array_slice($series, $half)));

        if ($last > $first * 1.05) return 'ascendente';
        if ($last < $first * 0.95) return 'descendente';
        return 'estable';
    }

    // ---------------------------------------------------------------------
    // VISION INTEGRAL (nuevos indicadores del panel)
    // ---------------------------------------------------------------------

    public function getOverview(): array
    {
        return Cache::remember('scci.overview_v1', $this->ttl, function () {
            return [
                'resumen'             => $this->resumenIntegral(),
                'top_clientes'        => $this->topClientes(),
                'top_proveedores'     => $this->topProveedores(),
                'contenedores_estado' => $this->contenedoresPorEstado(),
                'solicitudes_estado'  => $this->solicitudesPorEstado(),
                'bl_por_mes'          => $this->blPorMes(),
            ];
        });
    }

    protected function resumenIntegral(): array
    {
        $num = fn (string $sql) => $this->safeCount(fn () => (int) (DB::selectOne($sql)->n ?? 0));

        $totalSol   = $num('SELECT COUNT(*) n FROM `Solicitudes`');
        $aprobadas  = $num("SELECT COUNT(*) n FROM `Solicitudes` WHERE estado='aprobada'");
        $canceladas = $num("SELECT COUNT(*) n FROM `Solicitudes` WHERE estado='cancelada'");
        $pendientes = $num('SELECT COUNT(*) n FROM `Solicitudes` WHERE `Pendiente Contratar`=1');

        $valorContratos = 0.0;
        $ticketPromedio = 0.0;
        try {
            $row = DB::selectOne('SELECT SUM(`Valor Ctto CUC`) total, AVG(`Valor Ctto CUC`) promedio FROM `Contratos`');
            $valorContratos = round((float) ($row->total ?? 0), 2);
            $ticketPromedio = round((float) ($row->promedio ?? 0), 2);
        } catch (\Throwable $e) {
            // valores por defecto
        }

        return [
            'total_solicitudes'      => $totalSol,
            'solicitudes_aprobadas'  => $aprobadas,
            'solicitudes_canceladas' => $canceladas,
            'pendientes_contratar'   => $pendientes,
            'tasa_aprobacion'        => $totalSol > 0 ? round($aprobadas / $totalSol * 100, 1) : 0.0,
            'total_contratos'        => $num('SELECT COUNT(*) n FROM `Contratos`'),
            'valor_contratos_cuc'    => $valorContratos,
            'ticket_promedio_cuc'    => $ticketPromedio,
            'total_clientes'         => $num('SELECT COUNT(*) n FROM `Nomenclador Clientes`'),
            'total_proveedores'      => $num('SELECT COUNT(*) n FROM `Nomenclador Proveedores`'),
            'total_productos'        => $num('SELECT COUNT(*) n FROM `Nomenclador Tipos Productos`'),
            'total_paises'           => $num('SELECT COUNT(*) n FROM `Nomenclador Paises`'),
            'total_contenedores'     => $num('SELECT COUNT(*) n FROM aduana_contenedores WHERE deleted_at IS NULL'),
            'total_bl'               => $num('SELECT COUNT(*) n FROM aduana_bills_of_lading WHERE deleted_at IS NULL'),
        ];
    }

    protected function topClientes(): array
    {
        try {
            return DB::select("
                SELECT c.`Cliente` AS nombre, COUNT(*) AS total
                FROM `Solicitudes` s
                INNER JOIN `Nomenclador Clientes` c ON s.`Id Cliente` = c.`Id Cliente`
                WHERE s.`Fecha Solicitud` >= DATE_SUB(CURDATE(), INTERVAL 18 MONTH)
                GROUP BY c.`Cliente`
                ORDER BY total DESC
                LIMIT 8
            ");
        } catch (\Throwable $e) {
            return [];
        }
    }

    protected function topProveedores(): array
    {
        try {
            return DB::select("
                SELECT p.`Proveedor` AS nombre,
                       COUNT(*) AS total,
                       SUM(c.`Valor Ctto CUC`) AS valor
                FROM `Contratos` c
                INNER JOIN `Nomenclador Proveedores` p ON c.`Id Proveedor` = p.`Id Proveedor`
                GROUP BY p.`Proveedor`
                ORDER BY total DESC
                LIMIT 8
            ");
        } catch (\Throwable $e) {
            return [];
        }
    }

    protected function contenedoresPorEstado(): array
    {
        $labels = [
            'EN_TRANSITO' => 'En tránsito', 'DESCARGADO' => 'Descargado',
            'HABILITADO'  => 'Habilitado',  'EXTRAIDO'    => 'Extraído',
            'DEVUELTO'    => 'Devuelto',    'EN_AFORO'    => 'En aforo',
            'RETENIDO'    => 'Retenido',
        ];
        try {
            $rows = DB::select('SELECT estado, COUNT(*) total FROM aduana_contenedores WHERE deleted_at IS NULL GROUP BY estado ORDER BY total DESC');
            return array_map(fn ($r) => [
                'estado' => $labels[$r->estado] ?? $r->estado,
                'total'  => (int) $r->total,
            ], $rows);
        } catch (\Throwable $e) {
            return [];
        }
    }

    protected function solicitudesPorEstado(): array
    {
        try {
            return DB::select("SELECT estado, COUNT(*) total FROM `Solicitudes` GROUP BY estado ORDER BY total DESC");
        } catch (\Throwable $e) {
            return [];
        }
    }

    protected function blPorMes(): array
    {
        try {
            $rows = DB::select("
                SELECT mes_reporte AS mes, COUNT(*) total
                FROM aduana_bills_of_lading
                WHERE deleted_at IS NULL AND mes_reporte IS NOT NULL AND mes_reporte <> ''
                GROUP BY mes_reporte
                ORDER BY MIN(id)
                LIMIT 12
            ");
            return array_map(fn ($r) => ['mes' => $r->mes, 'total' => (int) $r->total], $rows);
        } catch (\Throwable $e) {
            return [];
        }
    }
}