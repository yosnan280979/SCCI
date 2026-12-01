<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

/** Cumplimiento comercial: clasificación HS, aranceles, costo de importación y cribado. */
class TradeComplianceService
{
    public static function norm(?string $v): string
    {
        $v = mb_strtolower(trim((string) $v), 'UTF-8');
        $v = strtr($v, ['á'=>'a','é'=>'e','í'=>'i','ó'=>'o','ú'=>'u','ñ'=>'n','ü'=>'u']);
        return trim(preg_replace('/\s+/', ' ', preg_replace('/[^a-z0-9]+/', ' ', $v)));
    }

    public function findHs(string $descripcion, ?string $codigo = null): ?object
    {
        if ($codigo) {
            $fila = DB::table('scci_hs_codes')->where('codigo', $codigo)->first();
            if ($fila) return $fila;
        }
        $nombre = self::norm($descripcion);
        foreach (DB::table('scci_hs_codes')->where('activo', 1)->get() as $h) {
            foreach (explode(' ', (string) $h->keywords) as $k) {
                if ($k !== '' && mb_strpos($nombre, $k) !== false) return $h;
            }
        }
        return null;
    }

    public function assess(array $d, string $usuario): array
    {
        $hs = $this->findHs((string) ($d['descripcion'] ?? ''), $d['hs_code'] ?? null);
        $valor = (float) ($d['valor_cuc'] ?? 0);
        $arancel = $hs ? round($valor * ((float) $hs->arancel_cuc) / 100, 2) : 0.0;
        $impuestos = round(($valor + $arancel) * 0.10, 2);
        $total = round($valor + $arancel + $impuestos, 2);
        $decision = $hs
            ? 'Clasificación ' . $hs->codigo . ' · origen ' . ($d['pais_origen'] ?: 'no declarado') . '. Revisar con el especialista antes de importar.'
            : 'Sin código HS coincidente: requiere revisión manual obligatoria.';

        DB::table('scci_trade_assessments')->insert([
            'tipo' => $d['tipo'] ?? 'producto', 'referencia_id' => $d['referencia_id'] ?? null,
            'descripcion' => mb_substr((string) ($d['descripcion'] ?? ''), 0, 250),
            'hs_code_id' => $hs->id ?? null, 'pais_origen' => $d['pais_origen'] ?? null,
            'criterio_origen' => $d['criterio_origen'] ?? null, 'valor_cuc' => $valor,
            'arancel' => $arancel, 'impuestos' => $impuestos, 'landed_cost' => $total,
            'decision' => $decision, 'usuario' => $usuario,
            'created_at' => now(), 'updated_at' => now(),
        ]);
        return ['hs' => $hs?->codigo, 'arancel' => $arancel, 'impuestos' => $impuestos, 'landed_cost' => $total, 'decision' => $decision];
    }

    public function screen(string $nombre, string $tipo, $refId, string $usuario): array
    {
        $buscado = self::norm($nombre);
        $coincidencia = null;
        foreach (DB::table('scci_sanction_entries')->where('activo', 1)->get() as $e) {
            $normal = self::norm($e->nombre);
            if ($normal !== '' && (str_contains($buscado, $normal) || str_contains($normal, $buscado))) {
                $coincidencia = $e->nombre . ' (' . $e->lista . ')';
                break;
            }
        }
        DB::table('scci_sanction_screens')->insert([
            'nombre' => mb_substr($nombre, 0, 200), 'tipo' => $tipo, 'referencia_id' => $refId,
            'resultado' => $coincidencia ? 'ALERTA' : 'sin coincidencia', 'coincidencia' => $coincidencia,
            'usuario' => $usuario, 'created_at' => now(), 'updated_at' => now(),
        ]);
        return ['resultado' => $coincidencia ? 'alerta' : 'limpio', 'coincidencia' => $coincidencia];
    }

    public function licenciasPorVencer(int $dias = 30): array
    {
        return DB::table('scci_trade_licenses')
            ->where('estado', 'vigente')->whereNotNull('fecha_vencimiento')
            ->where('fecha_vencimiento', '<=', now()->addDays($dias)->toDateString())
            ->get()->all();
    }
}
