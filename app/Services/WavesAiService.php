<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

/** Agentes de IA locales para las tres olas: comercio, compras y gobernanza. */
class WavesAiService
{
    private LocalAiService $ai;

    public function __construct(LocalAiService $ai) { $this->ai = $ai; }

    private function preguntar(string $sistema, string $prompt, int $tokens = 400): ?string
    {
        try {
            if (!$this->ai->available()) return null;
            $base = rtrim(env('LOCAL_AI_URL', 'http://127.0.0.1:8080'), '/');
            $r = Http::timeout(25)->post($base . '/v1/chat/completions', [
                'model' => 'local',
                'messages' => [
                    ['role' => 'system', 'content' => $sistema],
                    ['role' => 'user', 'content' => $prompt],
                ],
                'temperature' => 0.25, 'max_tokens' => $tokens, 'stream' => false,
            ]);
            if (!$r->successful()) return null;
            $texto = $r->json('choices.0.message.content');
            return is_string($texto) && trim($texto) !== '' ? trim($texto) : null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function json(string $texto): ?array
    {
        $texto = preg_replace('~^```(?:json)?\s*|\s*```$~iu', '', $texto);
        $ini = strpos($texto, '['); $fin = strrpos($texto, ']');
        if ($ini === false || $fin === false) return null;
        $d = json_decode(substr($texto, $ini, $fin - $ini + 1), true);
        return is_array($d) ? $d : null;
    }

    public function insight(string $tipo, string $titulo, string $texto, $ref = null, string $idioma = 'es'): void
    {
        DB::table('scci_ai_insights')->insert([
            'tipo' => $tipo, 'titulo' => mb_substr($titulo, 0, 200), 'texto' => $texto,
            'referencia_id' => $ref, 'idioma' => $idioma,
            'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    /** Clasificación HS asistida, con respaldo al clasificador por palabras clave. */
    public function clasificarHs(string $descripcion, ?string $pais = null): array
    {
        $catalogo = DB::table('scci_hs_codes')->where('activo', 1)
            ->get()->map(fn($h) => $h->codigo . ' ' . $h->descripcion)->implode('; ');
        $resp = $this->preguntar(
            'Eres un especialista en aduanas. Responde únicamente con: CODIGO|razón breve de 1 frase.',
            "Producto: {$descripcion}\nPaís de origen: " . ($pais ?: 'no declarado') . "\nCatálogo disponible: {$catalogo}"
        );
        $codigo = null; $razon = null;
        if ($resp && preg_match('~([0-9]{4}\.?[0-9]{2})~u', $resp, $m)) {
            $codigo = $m[1];
            $sep = mb_strpos($resp, '|');
            $razon = $sep !== false ? trim(mb_substr($resp, $sep + 1)) : 'Clasificación propuesta por el modelo local.';
            if ($razon === '') $razon = 'Clasificación propuesta por el modelo local.';
        }
        if (!$codigo) {
            $h = app(TradeComplianceService::class)->findHs($descripcion);
            $codigo = $h?->codigo;
            $razon = $h ? 'Clasificación por palabras clave del catálogo.' : 'Sin coincidencia: requiere revisión humana.';
        }
        return ['codigo' => $codigo, 'razon' => $razon, 'ia' => (bool) $resp];
    }

    /** Genera explicación legible de una evaluación comercial ya calculada. */
    public function explicarEvaluacion(array $eval): ?string
    {
        $texto = $this->preguntar(
            'Eres un analista de comercio exterior. Explica en 2 frases el riesgo y la decisión, en español neutro.',
            'Producto: ' . ($eval['descripcion'] ?? '') . '. Origen: ' . ($eval['pais_origen'] ?? 'no declarado') .
            '. Código HS: ' . ($eval['hs'] ?? 'sin clasificar') . '. Costo total CUC: ' . ($eval['landed_cost'] ?? 0)
        );
        if ($texto) $this->insight('comercio', 'Explicación de evaluación HS', $texto, $eval['id'] ?? null);
        return $texto;
    }

    /** Extrae obligaciones del detalle de contrato y las registra como pendientes. */
    public function extraerObligaciones(int $contratoId): int
    {
        $filas = DB::table('Descripcion Contrato')->where('Id Ctto', $contratoId)->limit(10)->get();
        if ($filas->isEmpty()) return 0;
        $texto = $filas->map(fn($r) => implode(' ', array_filter((array) $r, fn($v) => is_string($v) || is_numeric($v))))
            ->implode(' | ');
        $resp = $this->preguntar(
            'Extrae obligaciones contractuales. Devuelve SOLO un array JSON con objetos titulo, responsable, fecha_limite (YYYY-MM-DD o null), dias_recordatorio.',
            mb_substr($texto, 0, 2500), 500
        );
        $datos = $resp ? $this->json($resp) : null;
        if (!$datos) return 0;
        $n = 0;
        foreach (array_slice($datos, 0, 8) as $o) {
            $titulo = trim((string) ($o['titulo'] ?? ''));
            if ($titulo === '') continue;
            DB::table('scci_contract_obligations')->insert([
                'contrato_id' => $contratoId, 'titulo' => mb_substr($titulo, 0, 200),
                'responsable' => isset($o['responsable']) ? mb_substr((string) $o['responsable'], 0, 80) : null,
                'fecha_limite' => preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) ($o['fecha_limite'] ?? '')) ? $o['fecha_limite'] : null,
                'dias_recordatorio' => (int) ($o['dias_recordatorio'] ?? 15),
                'estado' => 'pendiente', 'created_at' => now(), 'updated_at' => now(),
            ]);
            $n++;
        }
        if ($n) $this->insight('contratos', 'Obligaciones extraídas por IA', "Se extrajeron {$n} obligaciones del contrato #{$contratoId}.", $contratoId);
        return $n;
    }

    /** Explica una excepción de matching y sugiere acción correctiva. */
    public function resolverExcepcion(int $exceptionId): ?string
    {
        $e = DB::table('scci_invoice_exceptions')->find($exceptionId);
        if (!$e) return null;
        $texto = $this->preguntar(
            'Eres un analista de cuentas por pagar. En 2 frases explica la causa probable y la acción correctiva.',
            "Tipo: {$e->tipo}. Diferencia: {$e->diferencia}. Estado: {$e->estado}."
        );
        if ($texto) {
            DB::table('scci_invoice_exceptions')->where('id', $exceptionId)->update(['notas' => $texto, 'updated_at' => now()]);
            $this->insight('compras', 'Diagnóstico de excepción', $texto, $exceptionId);
        }
        return $texto;
    }

    /** Justifica la adjudicación de un evento RFQ con razonamiento de negocio. */
    public function justificarAdjudicacion(int $eventId): ?string
    {
        $bids = DB::table('scci_rfq_bids')->where('event_id', $eventId)->get();
        if ($bids->isEmpty()) return null;
        $resumen = $bids->map(fn($b) => "Oferta {$b->id}: precio {$b->precio}, plazo {$b->plazo_dias}, calidad {$b->calidad}, riesgo {$b->riesgo}, puntaje {$b->puntaje}")
            ->implode('; ');
        $texto = $this->preguntar(
            'Eres un comité de compras. En 2 frases justifica por qué la oferta ganadora es la mejor, mencionando precio y riesgo.',
            $resumen
        );
        if ($texto) {
            $ganadora = DB::table('scci_rfq_bids')->where('event_id', $eventId)->where('ganador', 1)->value('id');
            if ($ganadora) DB::table('scci_rfq_bids')->where('id', $ganadora)->update(['notas' => $texto, 'updated_at' => now()]);
            $this->insight('sourcing', 'Justificación de adjudicación', $texto, $eventId);
        }
        return $texto;
    }

    /** Clasifica severidad y propone mitigación para un hallazgo de riesgo. */
    public function clasificarHallazgo(int $findingId): ?string
    {
        $f = DB::table('scci_risk_findings')->find($findingId);
        if (!$f) return null;
        $resp = $this->preguntar(
            'Eres un analista de riesgo de terceros. Devuelve SOLO: severidad(bajo|medio|alto)|mitigación en 1 frase.',
            "Tipo: {$f->tipo}. Hallazgo: {$f->hallazgo}. Severidad actual: {$f->severidad}."
        );
        if (!$resp) return null;
        $partes = explode('|', $resp, 2);
        $sev = strtolower(trim($partes[0]));
        if (in_array($sev, ['bajo', 'medio', 'alto'], true)) {
            DB::table('scci_risk_findings')->where('id', $findingId)->update([
                'severidad' => $sev, 'evidencia' => trim($partes[1] ?? ''), 'updated_at' => now(),
            ]);
        }
        $this->insight('riesgo', 'Evaluación de hallazgo', $resp, $findingId);
        return $resp;
    }

    /** Resumen ejecutivo de gasto por categoría. */
    public function resumenSpend(int $anio): ?string
    {
        $filas = app(SpendService::class)->resumen($anio);
        if (!$filas) return null;
        $datos = implode('; ', array_map(fn($r) => $r->categoria . ': ' . round($r->total, 2) . ' CUC', $filas));
        $texto = $this->preguntar(
            'Eres un analista financiero. En 3 frases resume el gasto por categoría y señala la mayor oportunidad de ahorro.',
            "Año {$anio}. Datos: {$datos}"
        );
        if ($texto) $this->insight('gasto', "Resumen de gasto {$anio}", $texto, $anio);
        return $texto;
    }
}
