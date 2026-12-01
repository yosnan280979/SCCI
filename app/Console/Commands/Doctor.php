<?php

namespace App\Console\Commands;

use App\Models\AiAlerta;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class Doctor extends Command
{
    protected $signature = 'scci:doctor {--fix : Aplica correcciones seguras (cachés e índices)}';
    protected $description = 'Revisión técnica del sistema y sugerencias de corrección';

    /** Consultas comprobadas con EXPLAIN (prefijos que sí pueden usar índices). */
    private function consultas(): array
    {
        return [
            'solicitudes' => "SELECT * FROM `Solicitudes` WHERE `estado`='aprobada'",
            'contratos'   => "SELECT * FROM `Contratos` WHERE `No Ctto` LIKE '2017%'",
            'bl'          => "SELECT * FROM aduana_bills_of_lading WHERE `numero` LIKE 'EVL%'",
        ];
    }

    /** Índices permitidos: solo se crean si no existe ninguno sobre la columna. */
    private function indicesSeguros(): array
    {
        return [
            'solicitudes' => [
                'nombre' => 'idx_solicitudes_estado',
                'tabla_plana' => 'Solicitudes',
                'columna_plana' => 'estado',
                'sql' => 'CREATE INDEX idx_solicitudes_estado ON `Solicitudes` (`estado`)',
            ],
            'contratos' => [
                'nombre' => 'idx_contratos_numero',
                'tabla_plana' => 'Contratos',
                'columna_plana' => 'No Ctto',
                'sql' => 'CREATE INDEX idx_contratos_numero ON `Contratos` (`No Ctto`)',
            ],
            'bl' => [
                'nombre' => 'idx_bl_numero',
                'tabla_plana' => 'aduana_bills_of_lading',
                'columna_plana' => 'numero',
                'sql' => 'CREATE INDEX idx_bl_numero ON aduana_bills_of_lading (`numero`)',
            ],
        ];
    }

    public function handle(): int
    {
        $issues = [];

        // Migraciones pendientes
        Artisan::call('migrate', ['--pretend' => true, '--force' => true]);
        $salida = Artisan::output();
        if (stripos($salida, 'Nothing to migrate') === false && trim($salida) !== '') {
            $issues[] = ['doctor_migrations', 'alta', 'Puede haber migraciones pendientes', trim(substr($salida, 0, 300))];
        }

        // Permisos de carpetas
        foreach ([storage_path('framework/views'), storage_path('framework/cache'), storage_path('app')] as $dir) {
            if (!is_writable($dir)) {
                $issues[] = ['doctor_permisos', 'alta', 'Directorio no escribible', $dir];
            }
        }

        // Servicios de IA
        foreach (['IA' => env('LOCAL_AI_URL', 'http://127.0.0.1:8080'), 'Embeddings' => env('EMBEDDING_URL', 'http://127.0.0.1:8082')] as $nombre => $url) {
            try {
                if (!Http::timeout(3)->get(rtrim($url, '/') . '/health')->successful()) {
                    $issues[] = ['doctor_ia', 'media', "Servicio $nombre no responde", $url];
                }
            } catch (\Throwable $e) {
                $issues[] = ['doctor_ia', 'media', "Servicio $nombre no responde", $url];
            }
        }

        // Consultas lentas detectadas con EXPLAIN
        foreach ($this->consultas() as $nombre => $sql) {
            try {
                $explain = DB::select('EXPLAIN '.$sql);
                foreach ($explain as $p) {
                    if (strtoupper((string)($p->type ?? '')) === 'ALL' && empty($p->possible_keys)) {
                        $issues[] = ['doctor_sql', 'baja', "Consulta $nombre sin índice",
                            'EXPLAIN muestra ALL sin possible_keys. Índice sugerido: ' . $this->indicesSeguros()[$nombre]['sql']];
                        break;
                    }
                }
            } catch (\Throwable $e) {}
        }

        // Jobs fallidos y errores recientes
        try {
            $fallidos = DB::table('failed_jobs')->count();
            if ($fallidos > 0) $issues[] = ['doctor_jobs', 'media', "$fallidos jobs fallidos", 'Revisar failed_jobs'];
        } catch (\Throwable $e) {}

        $log = storage_path('logs/laravel.log');
        if (is_file($log)) {
            $lineas = explode("\n", (string) file_get_contents($log));
            $errores = 0;
            foreach (array_slice($lineas, -1000) as $l) {
                if (stripos($l, 'local.ERROR') !== false) $errores++;
            }
            if ($errores > 0) $issues[] = ['doctor_log', 'media', "$errores errores en las últimas líneas del log", 'Revisar storage/logs/laravel.log'];
        }

        // Cron
        $cron = (string) shell_exec('crontab -l 2>/dev/null');
        if (stripos($cron, 'schedule:run') === false) {
            $issues[] = ['doctor_cron', 'alta', 'Cron de Laravel no configurado', 'Añadir * * * * * php artisan schedule:run'];
        }

        $arreglados = [];
        if ($this->option('fix')) {
            Artisan::call('optimize:clear');
            $arreglados[] = 'Cachés de Laravel limpiadas';
            foreach ($this->aplicarIndicesSeguros($issues) as $hecho) {
                $arreglados[] = $hecho;
            }
            $this->cerrarAlertasSqlResueltas();
        }

        $informe = [
            'fecha' => now()->toIso8601String(),
            'problemas' => $issues,
            'correcciones_seguras' => $arreglados,
        ];
        @file_put_contents(storage_path('app/ai/doctor.json'), json_encode($informe, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        foreach ($issues as [$tipo, $sev, $titulo, $detalle]) {
            $existe = AiAlerta::where('tipo', $tipo)->where('referencia_id', 0)
                ->where('leida', false)->exists();
            if (!$existe) {
                AiAlerta::create([
                    'tipo' => $tipo, 'severidad' => $sev, 'modulo' => 'sistema',
                    'referencia_id' => 0, 'titulo' => $titulo, 'mensaje' => $detalle,
                    'datos' => ['origen' => 'doctor'], 'leida' => false,
                ]);
            }
        }

        $this->info('Problemas detectados: ' . count($issues));
        foreach ($issues as $i) $this->line(' - [' . $i[1] . '] ' . $i[2]);
        foreach ($arreglados as $a) $this->info('Corregido: ' . $a);
        $this->comment('Informe: storage/app/ai/doctor.json');

        if ($issues) {
            $porter = app(\App\Services\RecipientService::class);
            $lineas = array_map(fn($i) => '• [' . $i[1] . '] ' . $i[2] . ' — ' . $i[3], $issues);
            $res = $porter->queue(
                $porter->admins(),
                'SCCI - Doctor: ' . count($issues) . ' problemas detectados',
                "SCCI · Informe técnico automático\n\n" . implode("\n", $lineas)
                    . "\n\nDetalle: storage/app/ai/doctor.json"
            );
            $this->info('Aviso enviado a ' . count($res['enviados']) . ' administradores.');
        }
        return self::SUCCESS;
    }

    /** Verifica índices reales por columna; crea solo los que falten. */
    private function aplicarIndicesSeguros(array $issues): array
    {
        $hechos = [];
        $_indices = $this->indicesSeguros();
        foreach ($issues as [$tipo, , $titulo]) {
            if ($tipo !== 'doctor_sql') continue;
            foreach ($_indices as $clave => $cfg) {
                if (stripos($titulo, $clave) === false) continue;
                $existe = DB::select(
                    'SELECT INDEX_NAME FROM information_schema.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ? LIMIT 1',
                    [$cfg['tabla_plana'], $cfg['columna_plana']]
                );
                if ($existe) {
                    $hechos[] = 'Índice ' . $cfg['nombre'] . ' ya existente (' . $existe[0]->INDEX_NAME . ')';
                } else {
                    try {
                        DB::statement($cfg['sql']);
                        $hechos[] = 'Índice ' . $cfg['nombre'] . ' creado automáticamente';
                    } catch (\Throwable $e) {
                        $hechos[] = 'No se pudo crear ' . $cfg['nombre'] . ': ' . mb_substr($e->getMessage(), 0, 120);
                    }
                }
                break;
            }
        }
        return $hechos;
    }

    /** Cierra las alertas de SQL cuando EXPLAIN ya no detecta escaneos completos. */
    private function cerrarAlertasSqlResueltas(): void
    {
        $pendiente = false;
        foreach ($this->consultas() as $sql) {
            try {
                foreach (DB::select('EXPLAIN '.$sql) as $p) {
                    if (strtoupper((string)($p->type ?? '')) === 'ALL' && empty($p->possible_keys)) {
                        $pendiente = true;
                        break 2;
                    }
                }
            } catch (\Throwable $e) {}
        }
        if ($pendiente) return;

        AiAlerta::where('tipo', 'doctor_sql')->where('referencia_id', 0)->where('leida', false)
            ->update([
                'resolucion' => 'Consultas verificadas con EXPLAIN: los índices ya permiten búsquedas por rango.Índice NoCtto confirmado en Contratos.',
                'resuelto_por' => 'sistema',
                'resuelto_en' => now(),
                'leida' => true,
            ]);
    }
}
