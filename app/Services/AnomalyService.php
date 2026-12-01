<?php

namespace App\Services;

use App\Models\AiAlerta;
use App\Support\AduanaCatalog;
use Illuminate\Support\Facades\DB;

/** Reglas de detección de anomalías y alertas predictivas. */
class AnomalyService
{
    public function analyze(): array
    {
        $creadas = 0;
        $creadas += $this->blIncompletos();
        $creadas += $this->blFechas();
        $creadas += $this->blValoresAtipicos();
        $creadas += $this->duplicados();
        $creadas += $this->contenedoresEstancados();
        $creadas += $this->vencimientosCC();
        $resueltas = $this->sincronizarResueltas();
        return ['creadas' => $creadas, 'resueltas' => $resueltas, 'abiertas' => AiAlerta::conteoAbiertas()];
    }

    private function put(string $tipo, string $sev, string $modulo, $ref, string $titulo, string $mensaje, array $datos = [], array $explicacion = []): bool
    {
        $existe = AiAlerta::where('tipo', $tipo)->where('referencia_id', $ref)->exists();
        if ($existe) return false;
        if ($explicacion) $datos['explicacion'] = $explicacion;
        AiAlerta::create([
            'tipo'=>$tipo, 'severidad'=>$sev, 'modulo'=>$modulo, 'referencia_id'=>$ref,
            'titulo'=>$titulo, 'mensaje'=>$mensaje, 'datos'=>$datos,
            'creado_por'=>auth()->user()->Usuario ?? 'sistema',
            'leida'=>false,
        ]);
        return true;
    }

    private function blIncompletos(): int
    {
        $n = 0;
        $rows = DB::select("SELECT id, numero, cliente_id, proveedor_id, pais_origen, producto FROM aduana_bills_of_lading WHERE deleted_at IS NULL");
        foreach ($rows as $r) {
            $faltan = [];
            if (!$r->cliente_id) $faltan[] = 'cliente';
            if (!$r->proveedor_id) $faltan[] = 'proveedor';
            if (!trim((string)$r->pais_origen)) $faltan[] = 'país de origen';
            if (!trim((string)$r->producto)) $faltan[] = 'producto';
            if ($faltan) {
                $n += (int) $this->put('bl_incompleto', 'media', 'logistica', $r->id,
                    'B/L con datos incompletos',
                    'El B/L ' . ($r->numero ?: '#' . $r->id) . ' no tiene: ' . implode(', ', $faltan) . '.',
                    ['numero'=>$r->numero, 'faltan'=>$faltan],
                    ['regla'=>'B/L debe tener cliente, proveedor, país origen y producto','evidencia'=>'Faltan: '.implode(', ',$faltan),'impacto'=>'Afecta trazabilidad, conciliación y reportes','recomendacion'=>'Completar los campos faltantes desde la corrección o el formulario B/L']);
            }
        }
        return $n;
    }

    private function blFechas(): int
    {
        $n = 0;
        $rows = DB::select("SELECT id, numero, fecha_embarque, fecha_descarga FROM aduana_bills_of_lading WHERE deleted_at IS NULL AND fecha_embarque IS NOT NULL AND fecha_descarga IS NOT NULL AND fecha_descarga < fecha_embarque");
        foreach ($rows as $r) {
            $n += (int) $this->put('bl_fechas', 'alta', 'logistica', $r->id,
                'Fechas incoherentes en B/L',
                'El B/L ' . ($r->numero ?: '#' . $r->id) . ' tiene descarga anterior al embarque.',
                ['numero'=>$r->numero,'fecha_embarque'=>$r->fecha_embarque,'fecha_descarga'=>$r->fecha_descarga],
                ['regla'=>'fecha_descarga debe ser >= fecha_embarque','evidencia'=>"Embarque {$r->fecha_embarque}, descarga {$r->fecha_descarga}",'impacto'=>'Distorsiona lead time, KPIs y trazabilidad','recomendacion'=>'Verificar y corregir fechas con documento fuente']);
        }
        return $n;
    }

    private function blValoresAtipicos(): int
    {
        $n = 0;
        $rows = DB::select("SELECT id, numero, valor_factura, mes_reporte FROM aduana_bills_of_lading WHERE deleted_at IS NULL AND valor_factura > 0");
        $groups = [];
        foreach ($rows as $r) $groups[$r->mes_reporte ?: 'sin-mes'][] = (float)$r->valor_factura;
        $stats = [];
        foreach ($groups as $mes => $vals) {
            $avg = array_sum($vals) / count($vals);
            $var = 0;
            foreach ($vals as $v) $var += ($v - $avg) ** 2;
            $stats[$mes] = [$avg, sqrt($var / count($vals))];
        }
        foreach ($rows as $r) {
            [$avg, $sd] = $stats[$r->mes_reporte ?: 'sin-mes'];
            if ($sd > 0 && ($r->valor_factura - $avg) / $sd > 3) {
                $z = $sd > 0 ? round(($r->valor_factura - $avg) / $sd,2) : 0;
                $n += (int) $this->put('bl_valor_atipico', 'alta', 'logistica', $r->id,
                    'Valor de factura atípico',
                    'El B/L ' . ($r->numero ?: '#' . $r->id) . ' tiene un valor (' . number_format($r->valor_factura, 2) . ') muy por encima de la media del mes.',
                    ['numero'=>$r->numero, 'valor'=>(float)$r->valor_factura, 'media'=>round($avg,2), 'zscore'=>$z],
                    ['regla'=>'Valor factura > media + 3*desvío estándar del mes','evidencia'=>"Valor {$r->valor_factura}, media ".round($avg,2).", z-score {$z}",'impacto'=>'Posible error de captura o sobrecosto','recomendacion'=>'Validar factura fuente antes de aprobar/corregir']);
            }
        }
        return $n;
    }

    private function duplicados(): int
    {
        $n = 0;
        foreach ([
            ['aduana_clientes', 'cliente', 'Clientes duplicados', 'clientes'],
            ['aduana_proveedores', 'proveedor', 'Proveedores duplicados', 'proveedores'],
        ] as [$tabla, $tipo, $titulo, $catalogo]) {
            $rows = DB::select("SELECT id, nombre FROM `$tabla`");
            $seen = [];
            foreach ($rows as $r) {
                $k = AduanaCatalog::norm($r->nombre);
                if ($k === '') continue;
                if (isset($seen[$k])) {
                    $n += (int) $this->put('duplicado_' . $tipo, 'media', 'maestros', $r->id,
                        $titulo,
                        'Existen registros con nombres muy similares: "' . $r->nombre . '" y "' . $seen[$k] . '".',
                        ['nombre'=>$r->nombre, 'otro'=>$seen[$k]],
                        ['regla'=>'Nombres normalizados idénticos/similares indican posible duplicado','evidencia'=>"\"{$r->nombre}\" ~= \"{$seen[$k]}\"",'impacto'=>'Fragmenta historial, contratos y reportes','recomendacion'=>'Fusionar conservando el registro canónico']);
                } else {
                    $seen[$k] = $r->nombre;
                }
            }
        }
        return $n;
    }

    private function contenedoresEstancados(): int
    {
        $n = 0;
        $rows = DB::select("SELECT id, numero, estado, fecha_arribo FROM aduana_contenedores WHERE deleted_at IS NULL AND estado IN ('EN_AFORO','RETENIDO','EN_TRANSITO') AND fecha_arribo IS NOT NULL AND fecha_arribo < DATE_SUB(NOW(), INTERVAL 20 DAY)");
        foreach ($rows as $r) {
            $dias = $r->fecha_arribo ? (int) floor((time()-strtotime($r->fecha_arribo))/86400) : null;
            $n += (int) $this->put('contenedor_estancado', 'alta', 'logistica', $r->id,
                'Contenedor estancado',
                'El contenedor ' . $r->numero . ' lleva más de 20 días en estado ' . $r->estado . '.',
                ['numero'=>$r->numero, 'estado'=>$r->estado, 'fecha_arribo'=>$r->fecha_arribo, 'dias'=>$dias],
                ['regla'=>'Contenedor en EN_AFORO/RETENIDO/EN_TRANSITO con arribo > 20 días','evidencia'=>"Estado {$r->estado}, arribo {$r->fecha_arribo}, ~{$dias} días",'impacto'=>'Demurrage, retraso operativo y costo','recomendacion'=>'Verificar estado real y gestionar liberación/devolución']);
        }
        return $n;
    }

    private function vencimientosCC(): int
    {
        $n = 0;
        try {
            $rows = DB::select("SELECT `Id Proveedor`, `Proveedor`, `Vigencia CC` FROM `Nomenclador Proveedores` WHERE `Vigencia CC` IS NOT NULL AND `Vigencia CC` BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 30 DAY)");
            foreach ($rows as $r) {
                $n += (int) $this->put('vencimiento_cc', 'media', 'proveedores', $r->{'Id Proveedor'},
                    'Vencimiento de CC próximo',
                    'La vigencia de CC del proveedor ' . $r->Proveedor . ' vence en los próximos 30 días.',
                    ['proveedor'=>$r->Proveedor, 'vigencia'=>(string)$r->{'Vigencia CC'}],
                    ['regla'=>'Vigencia CC dentro de 30 días','evidencia'=>"Vigencia CC {$r->{'Vigencia CC'}}",'impacto'=>'Riesgo de contratar con proveedor no vigente','recomendacion'=>'Solicitar actualización de CC antes del vencimiento']);
            }
        } catch (\Throwable $e) {}
        return $n;
    }

    /** Cierra automáticamente las alertas cuyo problema ya fue corregido por la IA. */
    public function sincronizarResueltas(): int
    {
        $n = 0;
        foreach (AiAlerta::abiertas()->get() as $alerta) {
            $resuelta = false;
            switch ($alerta->tipo) {
                case 'bl_incompleto':
                    $r = DB::table('aduana_bills_of_lading')->where('id', $alerta->referencia_id)->first();
                    $resuelta = !$r || (
                        $r->cliente_id && $r->proveedor_id
                        && trim((string) $r->pais_origen) !== ''
                        && trim((string) $r->producto) !== ''
                    );
                    break;
                case 'bl_fechas':
                    $r = DB::table('aduana_bills_of_lading')->where('id', $alerta->referencia_id)->first();
                    $resuelta = !$r || !$r->fecha_embarque || !$r->fecha_descarga
                        || $r->fecha_descarga >= $r->fecha_embarque;
                    break;
                case 'contenedor_estancado':
                    $r = DB::table('aduana_contenedores')->where('id', $alerta->referencia_id)->first();
                    $resuelta = !$r || !in_array($r->estado, ['EN_AFORO', 'RETENIDO', 'EN_TRANSITO'], true)
                        || ($r->fecha_arribo && $r->fecha_arribo >= now()->subDays(20)->toDateString());
                    break;
                case 'vencimiento_cc':
                    $vigencia = DB::table('Nomenclador Proveedores')
                        ->where('Id Proveedor', $alerta->referencia_id)->value('Vigencia CC');
                    $resuelta = !$vigencia || $vigencia > now()->addDays(30)->toDateTimeString();
                    break;
                case 'duplicado_cliente':
                case 'duplicado_proveedor':
                    $tabla = $alerta->tipo === 'duplicado_cliente' ? 'aduana_clientes' : 'aduana_proveedores';
                    $nombre = (string) ($alerta->datos['nombre'] ?? '');
                    $existe = DB::table($tabla)->where('id', $alerta->referencia_id)
                        ->where('nombre', $nombre)->exists();
                    $resuelta = !$existe;
                    break;
            }
            if ($resuelta) {
                $alerta->update([
                    'resolucion' => 'Corregido automáticamente por los agentes de IA.',
                    'resuelto_por' => 'sistema',
                    'resuelto_en' => now(),
                    'leida' => true,
                ]);
                $n++;
            }
        }
        return $n;
    }
}
