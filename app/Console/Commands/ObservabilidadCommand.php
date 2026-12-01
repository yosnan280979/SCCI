<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class ObservabilidadCommand extends Command
{
    protected $signature = 'scci:observabilidad';
    protected $description = 'Consolida métricas de respuesta, errores y uptime';

    public function handle(): int
    {
        $hoy = now()->subDay();
        $m = DB::table('request_metrics')->where('created_at', '>=', $hoy);
        $total = (clone $m)->count();
        $promedio = (int) round((clone $m)->avg('ms') ?: 0);
        $maximo = (int) (clone $m)->max('ms') ?: 0;
        $lentas = (clone $m)->where('ms', '>', 2000)->count();
        $errores = (clone $m)->where('status', '>=', 500)->count();

        $log = storage_path('logs/laravel-' . now()->format('Y-m-d') . '.log');
        $erroresLog = is_file($log) ? substr_count((string) file_get_contents($log), 'local.ERROR') : 0;

        $servicios = [];
        foreach (['IA' => env('LOCAL_AI_URL', 'http://127.0.0.1:8080'),
                  'Embeddings' => env('EMBEDDING_URL', 'http://127.0.0.1:8082')] as $k => $url) {
            try { $servicios[$k] = Http::timeout(3)->get(rtrim($url, '/') . '/health')->successful() ? 'up' : 'down'; }
            catch (\Throwable $e) { $servicios[$k] = 'down'; }
        }

        foreach ([
            'requests_24h' => $total, 'avg_ms' => $promedio, 'max_ms' => $maximo,
            'slow_requests' => $lentas, 'http_5xx' => $errores, 'log_errors' => $erroresLog,
        ] as $tipo => $valor) {
            DB::table('observabilidad')->insert([
                'tipo' => $tipo, 'valor' => (string) $valor,
                'detalles' => json_encode(['fecha' => now()->toIso8601String()]),
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
        foreach ($servicios as $k => $v) {
            DB::table('observabilidad')->insert([
                'tipo' => 'uptime_' . strtolower($k), 'valor' => $v,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
        $this->info("Observabilidad: $total requests, promedio {$promedio}ms, errores $erroresLog");
        return self::SUCCESS;
    }
}
