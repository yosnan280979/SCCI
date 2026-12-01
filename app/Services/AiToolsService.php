<?php

namespace App\Services;

use App\Models\AiAlerta;
use App\Support\AduanaCatalog;
use Illuminate\Support\Facades\DB;

/** Herramientas de solo lectura que el asistente puede invocar. */
class AiToolsService
{
    public static function definitions(): array
    {
        return [
            self::def('get_kpis', 'Indicadores generales del sistema: solicitudes, contratos, proveedores, B/L y contenedores.'),
            self::def('search_solicitudes', 'Busca solicitudes por número, descripción o cliente.', ['query']),
            self::def('search_contratos', 'Busca contratos por número o proveedor.', ['query']),
            self::def('search_bl', 'Busca Bills of Lading por número, mes o cliente.', ['query']),
            self::def('search_clientes', 'Busca clientes por nombre.', ['query']),
            self::def('search_proveedores', 'Busca proveedores por nombre.', ['query']),
            self::def('search_manual', 'Busca en el manual del sistema cómo se usa una pantalla o función.', ['query']),
            self::def('get_alertas', 'Lista las anomalías y alertas abiertas del sistema.'),
        ];
    }

    private static function def(string $name, string $desc, array $params = []): array
    {
        $props = [];
        foreach ($params as $p) $props[$p] = ['type' => 'string', 'description' => 'Texto a buscar'];
        return [
            'type' => 'function',
            'function' => [
                'name' => $name,
                'description' => $desc,
                'parameters' => [
                    'type' => 'object',
                    'properties' => $props ?: new \stdClass(),
                    'required' => $params,
                ],
            ],
        ];
    }

    public function execute(string $name, array $args = []): array
    {
        $q = trim((string) ($args['query'] ?? ''));
        try {
            return match ($name) {
                'get_kpis' => $this->kpis(),
                'search_solicitudes' => $this->solicitudes($q),
                'search_contratos' => $this->contratos($q),
                'search_bl' => $this->bl($q),
                'search_clientes' => $this->clientes($q),
                'search_proveedores' => $this->proveedores($q),
                'search_manual' => app(ManualRagService::class)->search($q, 3),
                'get_alertas' => $this->alertas(),
                default => ['error' => 'Herramienta desconocida'],
            };
        } catch (\Throwable $e) {
            return ['error' => 'No se pudo ejecutar la consulta: ' . $e->getMessage()];
        }
    }

    private function kpis(): array
    {
        $r = app(\App\Services\CommercialIntelligenceService::class)->getOverview()['resumen'];
        return [
            'solicitudes' => $r['total_solicitudes'],
            'contratos' => $r['total_contratos'],
            'valor_contratos_usd' => $r['valor_contratos_cuc'],
            'ticket_promedio_usd' => $r['ticket_promedio_cuc'],
            'clientes' => $r['total_clientes'],
            'proveedores' => $r['total_proveedores'],
            'bl' => $r['total_bl'],
            'contenedores' => $r['total_contenedores'],
            'tasa_aprobacion' => $r['tasa_aprobacion'],
            'alertas_abiertas' => AiAlerta::conteoAbiertas(),
        ];
    }

    private function like(string $s): string
    {
        return '%' . str_replace(['%', '_'], ['\%', '\_'], $s) . '%';
    }

    private function solicitudes(string $q): array
    {
        $query = DB::table('Solicitudes')->select(
            'No Solicitud as numero', 'Fecha Solicitud as fecha', 'estado', 'Decripción Solicitud as descripcion'
        )->orderByDesc('Fecha Solicitud')->limit(8);
        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('No Solicitud', 'like', $this->like($q))
                  ->orWhere('Decripción Solicitud', 'like', $this->like($q));
            });
        }
        return $query->get()->map(fn($r) => [
            'numero' => $r->numero, 'fecha' => optional($r->fecha)->format('d/m/Y'),
            'estado' => $r->estado, 'descripcion' => mb_substr((string)$r->descripcion, 0, 120),
        ])->all();
    }

    private function contratos(string $q): array
    {
        $query = DB::table('Contratos')->select('No Ctto as numero', 'Valor Ctto CUC as valor')
            ->orderByDesc('Id Ctto')->limit(8);
        if ($q !== '') $query->where('No Ctto', 'like', $this->like($q));
        return $query->get()->map(fn($r) => ['numero' => $r->numero, 'valor_usd' => (float)$r->valor])->all();
    }

    private function bl(string $q): array
    {
        $query = DB::table('aduana_bills_of_lading')->select('numero', 'mes_reporte', 'pais_origen', 'producto')
            ->orderByDesc('id')->limit(8);
        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('numero', 'like', $this->like($q))
                  ->orWhere('mes_reporte', 'like', $this->like($q));
            });
        }
        return $query->get()->map(fn($r) => [
            'numero' => $r->numero, 'mes' => $r->mes_reporte,
            'pais' => $r->pais_origen, 'producto' => $r->producto,
        ])->all();
    }

    private function clientes(string $q): array
    {
        $query = DB::table('Nomenclador Clientes')->select('Cliente as nombre')->orderBy('Cliente')->limit(10);
        if ($q !== '') $query->where('Cliente', 'like', $this->like($q));
        return $query->pluck('nombre')->all();
    }

    private function proveedores(string $q): array
    {
        $query = DB::table('Nomenclador Proveedores')->select('Proveedor as nombre')->orderBy('Proveedor')->limit(10);
        if ($q !== '') $query->where('Proveedor', 'like', $this->like($q));
        return $query->pluck('nombre')->all();
    }

    private function alertas(): array
    {
        return AiAlerta::abiertas()->orderByDesc('id')->limit(10)
            ->get(['tipo', 'severidad', 'titulo', 'mensaje'])
            ->map(fn($a) => ['tipo'=>$a->tipo, 'severidad'=>$a->severidad, 'titulo'=>$a->titulo, 'mensaje'=>$a->mensaje])
            ->all();
    }
}
