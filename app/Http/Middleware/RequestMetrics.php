<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Registra tiempos de respuesta para observabilidad (muestreo 1 de cada 10). */
class RequestMetrics
{
    public function handle(Request $request, Closure $next)
    {
        $inicio = microtime(true);
        $response = $next($request);
        try {
            if (random_int(1, 10) === 1) {
                DB::table('request_metrics')->insert([
                    'metodo' => $request->method(),
                    'ruta' => mb_substr($request->path(), 0, 250),
                    'status' => $response->getStatusCode(),
                    'ms' => (int) round((microtime(true) - $inicio) * 1000),
                    'usuario' => auth()->user()->Usuario ?? null,
                    'created_at' => now(), 'updated_at' => now(),
                ]);
            }
        } catch (\Throwable $e) {
            // La métrica nunca debe afectar la respuesta.
        }
        return $response;
    }
}
