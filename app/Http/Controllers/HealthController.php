<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class HealthController extends Controller
{
    public function index(): JsonResponse
    {
        $checks = [];

        try {
            DB::select('select 1');
            $checks['database'] = 'ok';
        } catch (\Throwable $e) {
            $checks['database'] = 'fail: ' . $e->getMessage();
        }

        try {
            $file = storage_path('framework/.health_probe');
            file_put_contents($file, 'ok');
            unlink($file);
            $checks['storage'] = 'ok';
        } catch (\Throwable $e) {
            $checks['storage'] = 'fail: ' . $e->getMessage();
        }

        try {
            Cache::put('scci.health_probe', 'ok', 10);
            $checks['cache'] = Cache::get('scci.health_probe') === 'ok' ? 'ok' : 'fail';
        } catch (\Throwable $e) {
            $checks['cache'] = 'fail: ' . $e->getMessage();
        }

        $healthy = !in_array(false, array_map(
            fn ($v) => is_string($v) && str_starts_with($v, 'ok'),
            $checks
        ), true);

        return response()->json([
            'status'    => $healthy ? 'ok' : 'degraded',
            'app'       => config('app.name'),
            'version'   => app()->version(),
            'timestamp' => now()->toIso8601String(),
            'checks'    => $checks,
        ], $healthy ? 200 : 503);
    }
}
