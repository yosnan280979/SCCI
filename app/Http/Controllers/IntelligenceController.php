<?php

namespace App\Http\Controllers;

use App\Services\CommercialIntelligenceService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class IntelligenceController extends Controller
{
    public function __construct(protected CommercialIntelligenceService $intelligence)
    {
        $this->middleware('auth');
    }

    public function dashboard()
    {
        $kpis = $this->intelligence->getKPIs();
        $alertasAbiertas = \App\Models\AiAlerta::conteoAbiertas();
        return view('intelligence.dashboard', compact('kpis', 'alertasAbiertas'));
    }

    public function demandForecast(Request $request): JsonResponse
    {
        $months = max(1, min(12, (int) $request->input('months', 3)));
        try {
            $data = $this->intelligence->getDemandForecast($months);
        } catch (\Throwable $e) {
            Log::error('intelligence.demandForecast', ['message' => $e->getMessage()]);
            $data = ['history' => [], 'forecast' => [], 'insufficient_data' => true];
        }
        return $this->safeJson($this->sanitize($data));
    }

    public function priceForecast(Request $request): JsonResponse
    {
        $months = max(1, min(12, (int) $request->input('months', 3)));
        try {
            $data = $this->intelligence->getPriceForecast($months);
        } catch (\Throwable $e) {
            Log::error('intelligence.priceForecast', ['message' => $e->getMessage()]);
            $data = ['history' => [], 'forecast' => [], 'insufficient_data' => true];
        }
        return $this->safeJson($this->sanitize($data));
    }

    public function crossSell(Request $request): JsonResponse
    {
        try {
            $top  = max(1, min(50, (int) $request->input('top', 10)));
            $rows = $this->intelligence->getCrossSellMatrix($top);
            return $this->safeJson($this->sanitize($rows));
        } catch (\Throwable $e) {
            Log::error('intelligence.crossSell', ['message' => $e->getMessage()]);
            return response()->json([]);
        }
    }

    public function trends(): JsonResponse
    {
        try {
            $data = $this->intelligence->getTrends();
            return $this->safeJson($this->sanitize($data));
        } catch (\Throwable $e) {
            Log::error('intelligence.trends', ['message' => $e->getMessage()]);
            return response()->json([
                'solicitudes'     => 'insuficiente',
                'salidas_mercado' => 'insuficiente',
                'avg_ticket'      => 0,
            ]);
        }
    }

    public function overview(): JsonResponse
    {
        try {
            return $this->safeJson($this->sanitize($this->intelligence->getOverview()));
        } catch (\Throwable $e) {
            Log::error('intelligence.overview', ['message' => $e->getMessage()]);
            return response()->json([]);
        }
    }

    public function kpis(Request $request)
    {
        try {
            $kpis = $this->sanitize($this->intelligence->getKPIs());
        } catch (\Throwable $e) {
            Log::error('intelligence.kpis', ['message' => $e->getMessage()]);
            $kpis = [];
        }
        if ($request->wantsJson() || $request->query('format') === 'json') {
            return response()->json($kpis);
        }
        $alertasAbiertas = \App\Models\AiAlerta::conteoAbiertas();
        return view('intelligence.kpis', compact('kpis', 'alertasAbiertas'));
    }

    public function refresh()
    {
        Cache::flush();
        return response()->json(['ok' => true]);
    }

    // --- helpers de serialización segura ---

    protected function safeJson($data): JsonResponse
    {
        $flags = JSON_PARTIAL_OUTPUT_ON_ERROR;
        if (defined('JSON_INVALID_UTF8_SUBSTITUTE')) {
            $flags |= JSON_INVALID_UTF8_SUBSTITUTE;
        }

        $json = json_encode($data, $flags);
        if ($json === false) {
            Log::error('intelligence.json_encode', ['error' => json_last_error_msg()]);
            return response()->json([]);
        }

        return response()->json(json_decode($json, true));
    }

    protected function sanitize($value)
    {
        if (is_array($value)) {
            foreach ($value as $k => $v) {
                $value[$k] = $this->sanitize($v);
            }
            return $value;
        }

        if (is_string($value)) {
            // Tablas latin1 legacy → bytes no UTF-8 rompen json_encode
            if (!mb_check_encoding($value, 'UTF-8')) {
                $value = mb_convert_encoding($value, 'UTF-8', 'UTF-8');
            }
            return $value;
        }

        if (is_float($value) && (is_nan($value) || is_infinite($value))) {
            return 0.0;
        }

        return $value;
    }
}