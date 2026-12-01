<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class CompetitiveAdvantageService
{
    /* ===================== 1. PREDICTIVE ALERTS ===================== */
    public function generatePredictiveAlerts(): array
    {
        $created = 0;
        $created += $this->predictDelays();
        $created += $this->predictOvercosts();
        $created += $this->predictStockouts();
        $this->recordLineage('alertas_predictivas', null, 'Contratos/aduana_bills_of_lading', 'Generación de alertas predictivas', ['created'=>$created]);
        return ['created' => $created];
    }

    private function predictDelays(): int
    {
        if (!Schema::hasTable('aduana_bills_of_lading')) return 0;
        $q = DB::table('aduana_bills_of_lading');
        if (Schema::hasColumn('aduana_bills_of_lading', 'fecha_embarque')) {
            $q->whereNotNull('fecha_embarque')->where('fecha_embarque', '<', now()->subDays(30)->toDateString());
        } else {
            return 0;
        }
        foreach (['fecha_levante', 'fecha_habilitado', 'fecha_entreguese', 'fecha_extraccion', 'fecha_llegada'] as $col) {
            if (Schema::hasColumn('aduana_bills_of_lading', $col)) $q->whereNull($col);
        }
        $rows = $q->limit(100)->get();
        $n = 0;
        foreach ($rows as $r) {
            $dias = now()->diffInDays($r->fecha_embarque);
            $riesgo = min(99, max(40, (int) $dias));
            $id = $r->id ?? $r->Id ?? 0;
            $numero = $r->numero ?? $r->bl ?? $r->factura_numero ?? ('#' . $id);
            $n += $this->upsertAlert('demora', 'aduana_bills_of_lading', $id,
                'Posible demora en B/L ' . $numero,
                "B/L embarcado hace {$dias} días sin cierre logístico. Riesgo estimado {$riesgo}%.",
                $riesgo, now()->addDays(7)->toDateString(),
                ['dias_transito' => $dias, 'producto' => $r->producto ?? null]);
        }
        return $n;
    }

    private function predictOvercosts(): int
    {
        if (!Schema::hasTable('Contratos')) return 0;
        $valueCol = null;
        foreach (['Valor Ctto CUC', 'Valor Ctto USD', 'Valor Ctto Mon Prov'] as $c) {
            if (Schema::hasColumn('Contratos', $c)) { $valueCol = $c; break; }
        }
        if (!$valueCol) return 0;
        $all = DB::table('Contratos')->where($valueCol, '>', 0)->get();
        $recent = $all->filter(fn($r) => !$this->contractTooOld($r))->values();
        $avg = (float) ($recent->avg($valueCol) ?: 0);
        if ($avg <= 0) return 0;
        $rows = $recent->sortByDesc(Schema::hasColumn('Contratos', 'Id Ctto') ? 'Id Ctto' : $valueCol)->take(120);
        $n = 0;
        foreach ($rows as $r) {
            $val = (float) ($r->{$valueCol} ?? 0);
            if ($val > $avg * 1.5) {
                $riesgo = min(99, (int) round(($val / $avg) * 30));
                $id = $r->{'Id Ctto'} ?? $r->id ?? 0;
                $no = $r->{'No Ctto'} ?? $id;
                $n += $this->upsertAlert('sobrecosto', 'Contratos', $id,
                    'Sobrecosto potencial en contrato ' . $no,
                    "Valor {$val} supera 150% del promedio ({$avg}) (solo contratos de los ?ltimos 10 a?os).",
                    $riesgo, null, ['valor' => $val, 'promedio' => $avg, 'columna' => $valueCol]);
            }
        }
        return $n;
    }

    private function contractTooOld($r, int $years = 10): bool
    {
        $cutoff = (int) now()->year - $years;
        $no = (string) ($r->{'No Ctto'} ?? $r->no_ctto ?? '');
        if (preg_match('/(19|20)\d{2}/', $no, $m)) {
            return ((int) $m[0]) < $cutoff;
        }
        $firma = $r->firma_fecha ?? null;
        if ($firma) {
            if (preg_match('/(19|20)\d{2}/', (string) $firma, $m)) return ((int) $m[0]) < $cutoff;
        }
        return false;
    }

    private function predictStockouts(): int
    {
        if (!Schema::hasTable('Descripcion Solicitud') || !Schema::hasTable('aduana_bills_of_lading')) return 0;
        $prodCol = Schema::hasColumn('Descripcion Solicitud', 'Producto') ? 'Producto'
            : (Schema::hasColumn('Descripcion Solicitud', 'Tipo Producto') ? 'Tipo Producto' : null);
        if (!$prodCol) return 0;
        $blProdCol = Schema::hasColumn('aduana_bills_of_lading', 'producto') ? 'producto'
            : (Schema::hasColumn('aduana_bills_of_lading', 'Producto') ? 'Producto' : null);
        $blArriveCols = array_values(array_filter(['fecha_levante', 'fecha_habilitado', 'fecha_entreguese', 'fecha_llegada'],
            fn($c) => Schema::hasColumn('aduana_bills_of_lading', $c)));
        $sol = DB::table('Descripcion Solicitud')->select($prodCol)->whereNotNull($prodCol)
            ->where($prodCol, '<>', '')->groupBy($prodCol)->orderByRaw('COUNT(*) desc')->limit(30)->pluck($prodCol);
        $n = 0;
        foreach ($sol as $prod) {
            $q = DB::table('aduana_bills_of_lading');
            foreach ($blArriveCols as $c) $q->whereNull($c);
            if ($blProdCol) $q->where($blProdCol, 'like', '%' . $prod . '%');
            $enTransito = $q->count();
            if ($enTransito == 0) {
                $n += $this->upsertAlert('ruptura_stock', 'producto', 0,
                    'Riesgo de ruptura: ' . $prod,
                    "Producto con demanda histórica sin B/L en tránsito detectado.",
                    60, now()->addDays(30)->toDateString(), ['producto' => $prod]);
            }
        }
        return $n;
    }

    private function upsertAlert(string $tipo, string $entidadTipo, $entidadId, string $titulo, string $detalle, float $riesgo, $fecha, array $datos): int
    {
        $exists = DB::table('scci_predictive_alerts')->where('tipo', $tipo)
            ->where('entidad_tipo', $entidadTipo)->where('entidad_id', $entidadId)
            ->where('titulo', $titulo)->whereIn('estado', ['abierta','en_proceso','resuelto'])->exists();
        if ($exists) return 0;
        DB::table('scci_predictive_alerts')->insert([
            'tipo' => $tipo, 'entidad_tipo' => $entidadTipo, 'entidad_id' => $entidadId,
            'titulo' => $titulo, 'detalle' => $detalle, 'riesgo' => $riesgo, 'fecha_prevista' => $fecha,
            'estado' => 'abierta', 'datos' => json_encode($datos, JSON_UNESCAPED_UNICODE),
            'created_at' => now(), 'updated_at' => now(),
        ]);
        return 1;
    }

    /* ===================== 5. COMPLIANCE RULES ===================== */
    public function evaluateCompliance(string $entidadTipo, $entidadId, array $context): array
    {
        if (!Schema::hasTable('scci_compliance_rules')) return [];
        $rules = DB::table('scci_compliance_rules')->where('activo', 1)->get();
        $results = [];
        foreach ($rules as $rule) {
            if ($rule->objeto !== 'todos' && $rule->objeto !== $entidadTipo) continue;
            $value = data_get($context, $rule->campo);
            $hit = $this->matchRule($value, $rule->operador, $rule->valor);
            if ($hit) {
                $resultado = $rule->accion === 'bloquear' ? 'bloqueo' : ($rule->accion === 'avisar' ? 'alerta' : 'ok');
                DB::table('scci_compliance_checks')->insert([
                    'rule_id' => $rule->id, 'entidad_tipo' => $entidadTipo, 'entidad_id' => $entidadId,
                    'resultado' => $resultado, 'detalle' => $rule->mensaje ?: $rule->nombre,
                    'usuario' => auth()->user()->Usuario ?? 'sistema', 'created_at' => now(), 'updated_at' => now(),
                ]);
                $this->addDossier($entidadTipo, $entidadId, 'compliance_check', ['rule' => $rule->nombre, 'resultado' => $resultado]);
                $results[] = ['rule' => $rule->nombre, 'resultado' => $resultado, 'mensaje' => $rule->mensaje];
            }
        }
        return $results;
    }

    private function matchRule($value, string $op, string $expected): bool
    {
        if ($value === null) return false;
        $v = is_numeric($value) ? (float) $value : mb_strtolower((string) $value);
        $e = is_numeric($expected) ? (float) $expected : mb_strtolower($expected);
        return match ($op) {
            'eq' => $v == $e, 'neq' => $v != $e,
            'gt' => is_numeric($v) && is_numeric($e) && $v > $e,
            'lt' => is_numeric($v) && is_numeric($e) && $v < $e,
            'contains' => str_contains((string) $v, (string) $e),
            'in' => in_array((string) $v, array_map('trim', explode(',', (string) $e))),
            default => false,
        };
    }

    public function landedCost(array $in): array
    {
        $valor = (float) ($in['valor_mercancia'] ?? 0);
        $flete = (float) ($in['flete'] ?? 0);
        $seguro = (float) ($in['seguro'] ?? 0);
        $otros = (float) ($in['otros'] ?? 0);
        $base = $valor + $flete + $seguro;
        $arancelPct = (float) ($in['arancel_pct'] ?? 0);
        $impuestoPct = (float) ($in['impuesto_pct'] ?? 0);
        $arancel = $base * ($arancelPct / 100);
        $impuestos = ($base + $arancel) * ($impuestoPct / 100);
        $total = $base + $arancel + $impuestos + $otros;
        $detalle = compact('base', 'arancelPct', 'impuestoPct');
        $id = DB::table('scci_landed_cost_simulations')->insertGetId([
            'nombre' => $in['nombre'] ?? 'Simulación', 'producto_id' => $in['producto_id'] ?? null,
            'pais_origen' => $in['pais_origen'] ?? null, 'incoterm' => $in['incoterm'] ?? null,
            'valor_mercancia' => $valor, 'flete' => $flete, 'seguro' => $seguro, 'arancel' => $arancel,
            'impuestos' => $impuestos, 'otros' => $otros, 'total' => $total,
            'detalle' => json_encode($detalle), 'creado_por' => auth()->user()->Usuario ?? 'sistema',
            'created_at' => now(), 'updated_at' => now(),
        ]);
        $this->addDossier('landed_cost', $id, 'simulacion_creada', ['total' => $total]);
        return ['id' => $id, 'base' => $base, 'arancel' => $arancel, 'impuestos' => $impuestos, 'total' => $total];
    }

    /* ===================== 6. HUMAN-IN-CONTROL AUTOMATION ===================== */
    public function createDraft(string $tipo, string $titulo, string $contenido, array $datos = [], ?string $entidadTipo = null, $entidadId = null): int
    {
        $id = DB::table('scci_ai_drafts')->insertGetId([
            'tipo' => $tipo, 'entidad_tipo' => $entidadTipo, 'entidad_id' => $entidadId,
            'titulo' => $titulo, 'contenido' => $contenido, 'datos' => json_encode($datos, JSON_UNESCAPED_UNICODE),
            'estado' => 'pendiente', 'creado_por' => 'IA', 'created_at' => now(), 'updated_at' => now(),
        ]);
        $this->addDossier($entidadTipo ?: 'draft', $entidadId ?: $id, 'borrador_ia_creado', ['draft_id' => $id, 'tipo' => $tipo]);
        return $id;
    }

    public function approveDraft(int $id, bool $approve): array
    {
        $draft = DB::table('scci_ai_drafts')->where('id', $id)->first();
        $result = ['executed' => false, 'action' => null, 'message' => null];
        $estado = $approve ? 'aprobado' : 'rechazado';
        if ($approve && $draft && ($draft->tipo ?? '') === 'accion_segura') {
            $payload = json_decode($draft->contenido ?? '{}', true) ?: [];
            $action = $payload['action'] ?? null;
            $allowed = ['run_reconciliation','run_quality','run_benchmark','run_anomalies','run_predictive'];
            if (in_array($action, $allowed, true)) {
                try {
                    $res = $this->executeSafeAction($action, $payload['payload'] ?? []);
                    $estado = 'ejecutado';
                    $result = ['executed'=>true,'action'=>$action,'message'=>'Acción segura ejecutada','result'=>$res];
                } catch (\Throwable $e) {
                    $estado = 'error_ejecucion';
                    $result = ['executed'=>false,'action'=>$action,'message'=>$e->getMessage()];
                }
            } else {
                $result = ['executed'=>false,'action'=>$action,'message'=>'Acción no permitida en whitelist'];
            }
        }
        DB::table('scci_ai_drafts')->where('id', $id)->update([
            'estado' => $estado,
            'aprobado_por' => auth()->user()->Usuario ?? 'sistema',
            'aprobado_en' => now(), 'updated_at' => now(),
        ]);
        try { \App\Services\AuditService::log($approve?'draft_approve':'draft_reject','ai_draft',$id,$draft,$result + ['estado'=>$estado]); } catch (\Throwable $e) {}
        return $result;
    }

    public function executeSafeAction(string $action, array $payload = []): array
    {
        // Whitelist idempotente - solo acciones seguras, sin efectos destructivos
        return match($action) {
            'run_reconciliation' => $this->computeReconciliations(),
            'run_quality' => $this->computeDataQuality(),
            'run_benchmark' => ['ok'=>true,'result'=>$this->computeBenchmarks()],
            'run_anomalies' => app(\App\Services\AnomalyService::class)->analyze(),
            'run_predictive' => ['ok'=>true,'result'=>$this->runPredictiveAlerts()],
            default => throw new \InvalidArgumentException('Acción no permitida'),
        };
    }

    public function runExceptionPlaybooks(string $disparador, ?string $entidadTipo = null, $entidadId = null, array $detalle = []): int
    {
        if (!Schema::hasTable('scci_exception_playbooks')) return 0;
        $plays = DB::table('scci_exception_playbooks')->where('activo', 1)->where('disparador', $disparador)->get();
        $n = 0;
        foreach ($plays as $p) {
            $actions = json_decode($p->acciones ?: '[]', true) ?: [];
            $executed = [];
            foreach ($actions as $a) {
                $tipo = $a['tipo'] ?? '';
                if ($tipo === 'alerta') {
                    DB::table('scci_predictive_alerts')->insert([
                        'tipo' => 'excepcion', 'entidad_tipo' => $entidadTipo, 'entidad_id' => $entidadId,
                        'titulo' => $a['titulo'] ?? $p->nombre, 'detalle' => json_encode($detalle, JSON_UNESCAPED_UNICODE),
                        'riesgo' => 70, 'estado' => 'abierta', 'datos' => json_encode($a), 'created_at' => now(), 'updated_at' => now(),
                    ]);
                } elseif ($tipo === 'tarea' && Schema::hasTable('scci_workflow_tasks')) {
                    DB::table('scci_workflow_tasks')->insert([
                        'modulo' => $entidadTipo ?: 'general', 'referencia_id' => $entidadId, 'titulo' => $a['titulo'] ?? $p->nombre,
                        'aprobador' => $a['aprobador'] ?? null, 'estado' => 'pendiente',
                        'fecha_limite' => now()->addDays((int) ($a['dias'] ?? 2))->toDateString(),
                        'notas' => json_encode($detalle, JSON_UNESCAPED_UNICODE), 'created_at' => now(), 'updated_at' => now(),
                    ]);
                }
                $executed[] = $a;
            }
            DB::table('scci_exception_events')->insert([
                'playbook_id' => $p->id, 'disparador' => $disparador, 'entidad_tipo' => $entidadTipo, 'entidad_id' => $entidadId,
                'estado' => 'abierta', 'detalle' => json_encode($detalle, JSON_UNESCAPED_UNICODE),
                'acciones_ejecutadas' => json_encode($executed, JSON_UNESCAPED_UNICODE),
                'created_at' => now(), 'updated_at' => now(),
            ]);
            $this->recordLineage($entidadTipo ?: 'excepcion', $entidadId, 'scci_exception_playbooks', 'Ejecución playbook: ' . ($p->nombre ?? $disparador), ['disparador'=>$disparador,'playbook_id'=>$p->id]);
            $n++;
        }
        return $n;
    }

    /* ===================== 7. DATA ADVANTAGE ===================== */
    public function computeDataQuality(): array
    {
        $summary = [];
        $this->ensureQualityRunsTable();

        // Proveedores
        if (Schema::hasTable('Nomenclador Proveedores')) {
            $rows = DB::table('Nomenclador Proveedores')->limit(800)->get();
            $issues = 0; $total = max(1, count($rows));
            foreach ($rows as $r) {
                $score = 100; $i = [];
                $nombre = trim((string)($r->{'Proveedor'} ?? $r->nombre ?? ''));
                $email = trim((string)($r->{'Correo'} ?? $r->email ?? ''));
                $tel = trim((string)($r->{'Telefono'} ?? $r->{'Teléfono'} ?? $r->telefono ?? ''));
                if ($nombre === '') { $score -= 40; $i[] = 'nombre_vacio'; }
                if ($email === '') { $score -= 20; $i[] = 'email_vacio'; }
                elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) { $score -= 20; $i[] = 'email_invalido:' . $email; }
                if ($tel !== '' && !preg_match('/^[0-9+\-\s()]{6,25}$/', $tel)) { $score -= 10; $i[] = 'telefono_invalido:' . $tel; }
                $id = $r->{'Id Proveedor'} ?? $r->id ?? null;
                $issues += $this->persistQuality('proveedor', $id, $score, $i);
            }
            $summary['proveedores'] = ['total'=>$total,'con_issues'=>$issues,'score'=>round(100-($issues/$total*100),1)];
            $this->recordLineage('proveedores', null, 'Nomenclador Proveedores', 'Cálculo de calidad de datos', $summary['proveedores']);
        }

        // Contratos
        if (Schema::hasTable('Contratos')) {
            $rows = DB::table('Contratos')->limit(800)->get();
            $issues = 0; $total = max(1, count($rows));
            foreach ($rows as $r) {
                $score=100; $i=[];
                $no = trim((string)($r->{'No Ctto'} ?? $r->no_contrato ?? ''));
                $prov = $r->{'Id Proveedor'} ?? $r->id_proveedor ?? null;
                $mon = $r->{'Id Moneda'} ?? $r->id_moneda ?? null;
                $val = $r->{'Valor Ctto Mon Prov'} ?? $r->{'Valor Ctto CUC'} ?? $r->{'Valor Ctto USD'} ?? null;
                if ($no === '') { $score-=30; $i[]='no_contrato_vacio'; }
                if (empty($prov)) { $score-=25; $i[]='proveedor_faltante'; }
                if (empty($mon)) { $score-=10; $i[]='moneda_faltante'; }
                if ($val === null || $val === '' || (float)$val <= 0) { $score-=20; $i[]='valor_invalido'; }
                if (!empty($r->Cancelado) && !empty($r->Concluido)) { $score-=10; $i[]='estado_inconsistente'; }
                $id = $r->{'Id Ctto'} ?? $r->id ?? null;
                $issues += $this->persistQuality('contrato', $id, $score, $i);
            }
            $summary['contratos'] = ['total'=>$total,'con_issues'=>$issues,'score'=>round(100-($issues/$total*100),1)];
            $this->recordLineage('contratos', null, 'Contratos', 'Cálculo de calidad de datos', $summary['contratos']);
        }

        // Solicitudes
        $solTable = Schema::hasTable('Solicitudes') ? 'Solicitudes' : (Schema::hasTable('Solicitud Pedido') ? 'Solicitud Pedido' : null);
        if ($solTable) {
            $rows = DB::table($solTable)->limit(800)->get();
            $issues = 0; $total = max(1, count($rows));
            foreach ($rows as $r) {
                $score=100; $i=[];
                $no = trim((string)($r->{'No Solicitud'} ?? $r->id ?? ''));
                $fecha = $r->{'Fecha Solicitud'} ?? $r->fecha_solicitud ?? null;
                $desc = trim((string)($r->{'Decripción Solicitud'} ?? $r->{'Descripción Solicitud'} ?? $r->descripcion ?? ''));
                $estado = trim((string)($r->estado ?? ''));
                if ($no === '') { $score-=25; $i[]='no_solicitud_vacio'; }
                if (empty($fecha)) { $score-=20; $i[]='fecha_solicitud_faltante'; }
                if ($desc === '') { $score-=20; $i[]='descripcion_vacia'; }
                if ($estado === '') { $score-=10; $i[]='estado_faltante'; }
                $id = $r->{'Id Solicitud'} ?? $r->id ?? $no;
                $issues += $this->persistQuality('solicitud', is_numeric($id)?$id:null, $score, $i);
            }
            $summary['solicitudes'] = ['total'=>$total,'con_issues'=>$issues,'score'=>round(100-($issues/$total*100),1)];
            $this->recordLineage('solicitudes', null, $solTable, 'Cálculo de calidad de datos', $summary['solicitudes']);
        }

        // BL / Aduana
        if (Schema::hasTable('aduana_bills_of_lading')) {
            $rows = DB::table('aduana_bills_of_lading')->limit(800)->get();
            $issues = 0; $total = max(1, count($rows));
            foreach ($rows as $r) {
                $score=100; $i=[];
                $num = trim((string)($r->numero ?? ''));
                if ($num === '') { $score-=30; $i[]='numero_bl_vacio'; }
                if (empty($r->fecha_embarque)) { $score-=15; $i[]='fecha_embarque_faltante'; }
                if (empty($r->cliente_id)) { $score-=10; $i[]='cliente_faltante'; }
                if (empty($r->proveedor_id)) { $score-=10; $i[]='proveedor_faltante'; }
                if (!empty($r->fecha_embarque) && !empty($r->fecha_descarga) && strtotime($r->fecha_descarga) < strtotime($r->fecha_embarque)) { $score-=25; $i[]='fechas_incoherentes'; }
                $issues += $this->persistQuality('bl', $r->id ?? null, $score, $i);
            }
            $summary['bl'] = ['total'=>$total,'con_issues'=>$issues,'score'=>round(100-($issues/$total*100),1)];
            $this->recordLineage('bl', null, 'aduana_bills_of_lading', 'Cálculo de calidad de datos', $summary['bl']);
        }

        // Clientes
        if (Schema::hasTable('Nomenclador Clientes')) {
            $rows = DB::table('Nomenclador Clientes')->limit(800)->get();
            $issues = 0; $total = max(1, count($rows));
            foreach ($rows as $r) {
                $score=100; $i=[];
                $nombre = trim((string)($r->Cliente ?? $r->cliente ?? ''));
                if ($nombre === '') { $score-=50; $i[]='nombre_vacio'; }
                $id = $r->{'Id Cliente'} ?? $r->id ?? null;
                $issues += $this->persistQuality('cliente', $id, $score, $i);
            }
            $summary['clientes'] = ['total'=>$total,'con_issues'=>$issues,'score'=>round(100-($issues/$total*100),1)];
            $this->recordLineage('clientes', null, 'Nomenclador Clientes', 'Cálculo de calidad de datos', $summary['clientes']);
        }

        $this->recordQualityRun($summary);
        return $summary;
    }

    private function persistQuality(string $tipo, $id, int $score, array $issues): int
    {
        if (!$id || !Schema::hasTable('scci_data_quality_scores')) return $score < 100 ? 1 : 0;
        if ($score < 100) {
            DB::table('scci_data_quality_scores')->updateOrInsert(
                ['entidad_tipo'=>$tipo, 'entidad_id'=>$id, 'campo'=>'__registro'],
                ['score'=>$score, 'issues'=>json_encode($issues, JSON_UNESCAPED_UNICODE), 'updated_at'=>now(), 'created_at'=>now()]
            );
            return 1;
        }
        DB::table('scci_data_quality_scores')
            ->where(['entidad_tipo'=>$tipo,'entidad_id'=>$id,'campo'=>'__registro'])
            ->where('score','<',100)->delete();
        return 0;
    }

    private function ensureQualityRunsTable(): void
    {
        if (Schema::hasTable('scci_data_quality_runs')) return;
        Schema::create('scci_data_quality_runs', function ($t) {
            $t->id();
            $t->json('resumen')->nullable();
            $t->decimal('score_global',5,2)->default(100);
            $t->unsignedInteger('total_entidades')->default(0);
            $t->unsignedInteger('total_issues')->default(0);
            $t->timestamps();
        });
    }

    private function recordQualityRun(array $summary): void
    {
        if (!Schema::hasTable('scci_data_quality_runs')) return;
        $total=0; $issues=0;
        foreach ($summary as $v) { $total += (int)($v['total']??0); $issues += (int)($v['con_issues']??0); }
        $global = $total>0 ? round(100-($issues/$total*100),2) : 100;
        DB::table('scci_data_quality_runs')->insert([
            'resumen'=>json_encode($summary, JSON_UNESCAPED_UNICODE),
            'score_global'=>$global,
            'total_entidades'=>$total,
            'total_issues'=>$issues,
            'created_at'=>now(),'updated_at'=>now(),
        ]);
    }

    public function computeBenchmarks(): array
    {
        $out = [];
        if (Schema::hasTable('Contratos')) {
            $valueCol = null;
            foreach (['Valor Ctto USD', 'Valor Ctto CUC', 'Valor Ctto Mon Prov'] as $c) {
                if (Schema::hasColumn('Contratos', $c)) { $valueCol = $c; break; }
            }
            if ($valueCol) {
                $all = DB::table('Contratos')->where($valueCol, '>', 0)->get();
                $recent = $all->filter(fn($r) => !$this->contractTooOld($r))->values();
                $avg = (float) ($recent->avg($valueCol) ?: 0);
                DB::table('scci_benchmarks')->updateOrInsert(
                    ['categoria' => 'contratos', 'clave' => 'valor_promedio'],
                    ['valor' => $avg, 'unidad' => 'Valor Ctto USD', 'muestras' => $recent->count(), 'detalle' => json_encode(['fuente' => 'Contratos', 'columna' => $valueCol, 'filtro' => 'ultimos_10_anios'], JSON_UNESCAPED_UNICODE), 'updated_at' => now(), 'created_at' => now()]
                );
                $out['contratos_valor_promedio'] = $avg;
            }
        }
        if (Schema::hasTable('aduana_bills_of_lading') && Schema::hasColumn('aduana_bills_of_lading', 'fecha_embarque')) {
            $bestCol = null; $bestCount = 0;
            foreach (['fecha_llegada', 'fecha_habilitado', 'fecha_entreguese', 'fecha_levante', 'fecha_descarga', 'fecha_extraccion'] as $c) {
                if (!Schema::hasColumn('aduana_bills_of_lading', $c)) continue;
                $n = DB::table('aduana_bills_of_lading')->whereNotNull('fecha_embarque')->whereNotNull($c)->count();
                if ($n > $bestCount) { $bestCount = $n; $bestCol = $c; }
            }
            $avgDays = 0.0;
            if ($bestCol && $bestCount > 0) {
                $avgDays = (float) (DB::table('aduana_bills_of_lading')
                    ->whereNotNull('fecha_embarque')->whereNotNull($bestCol)
                    ->selectRaw("AVG(GREATEST(DATEDIFF(`{$bestCol}`,`fecha_embarque`),0)) v")->value('v') ?: 0);
            }
            DB::table('scci_benchmarks')->updateOrInsert(
                ['categoria' => 'logistica', 'clave' => 'transito_promedio_dias'],
                ['valor' => $avgDays, 'unidad' => 'dias', 'muestras' => $bestCount, 'detalle' => json_encode(['fuente' => 'aduana_bills_of_lading', 'hasta' => $bestCol], JSON_UNESCAPED_UNICODE), 'updated_at' => now(), 'created_at' => now()]
            );
            $out['transito_promedio_dias'] = $avgDays;
            $this->recordLineage('logistica', null, 'aduana_bills_of_lading', 'Cálculo benchmark tránsito promedio', ['columna_hasta'=>$bestCol,'muestras'=>$bestCount,'valor'=>$avgDays]);
        }
        if (isset($out['contratos_valor_promedio'])) {
            $this->recordLineage('contratos', null, 'Contratos', 'Cálculo benchmark valor promedio', ['valor'=>$out['contratos_valor_promedio']]);
        }
        return $out;
    }

    /* ===================== DATA LINEAGE ===================== */
    public function recordLineage(string $entidadTipo, $entidadId, string $fuente, ?string $transformacion = null, array $detalle = [], ?string $usuario = null): void
    {
        if (!Schema::hasTable('scci_data_lineage')) return;
        DB::table('scci_data_lineage')->insert([
            'entidad_tipo' => $entidadTipo,
            'entidad_id' => $entidadId ? (int) $entidadId : null,
            'fuente' => mb_substr($fuente, 0, 120),
            'transformacion' => $transformacion ? mb_substr($transformacion, 0, 120) : null,
            'usuario' => $usuario ?: (auth()->user()->Usuario ?? 'sistema'),
            'detalle' => $detalle ? json_encode($detalle, JSON_UNESCAPED_UNICODE) : null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /* ===================== 4/5 helpers ===================== */
    public function addDossier(string $entidadTipo, $entidadId, string $evento, array $datos = [], ?string $documento = null): void
    {
        if (!Schema::hasTable('scci_operation_dossiers')) return;
        DB::table('scci_operation_dossiers')->insert([
            'entidad_tipo' => $entidadTipo, 'entidad_id' => $entidadId, 'evento' => $evento,
            'usuario' => auth()->user()->Usuario ?? 'sistema', 'documento' => $documento,
            'datos' => json_encode($datos, JSON_UNESCAPED_UNICODE), 'created_at' => now(), 'updated_at' => now(),
        ]);
        $this->recordLineage($entidadTipo, $entidadId, 'scci_operation_dossiers', 'Evento de expediente/custodia: ' . $evento, ['evento' => $evento]);
        if (Schema::hasTable('scci_custody_chain')) {
            DB::table('scci_custody_chain')->insert([
                'entidad_tipo' => $entidadTipo, 'entidad_id' => $entidadId, 'accion' => $evento,
                'hash' => hash('sha256', $entidadTipo . '|' . $entidadId . '|' . $evento . '|' . now()->toIso8601String() . '|' . Str::random(8)),
                'usuario' => auth()->user()->Usuario ?? 'sistema', 'metadatos' => json_encode($datos, JSON_UNESCAPED_UNICODE),
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }

    /* ===================== 6. CONCILIACIÓN AUTOMÁTICA ===================== */
    public function computeReconciliations(): array
    {
        $this->ensureReconciliationTable();
        if (!Schema::hasTable('scci_reconciliations')) return ['total'=>0,'issues'=>[]];
        // Mark previous open as revisado=false; we'll upsert current
        DB::table('scci_reconciliations')->where('estado','abierto')->update(['estado'=>'obsoleto','updated_at'=>now()]);

        $issues = [];
        $add = function(string $tipo, string $entTipo, $entId, $ref, string $sev, string $dif, array $det=[]) use (&$issues) {
            $ref = (string)($ref ?? $entId ?? '');
            $issues[] = compact('tipo','entTipo','entId','ref','sev','dif','det');
        };

        $bls = Schema::hasTable('aduana_bills_of_lading') ? DB::table('aduana_bills_of_lading')->get() : collect();
        $blNums = $bls->pluck('numero')->filter()->map(fn($v)=>trim((string)$v))->filter()->values()->all();
        $blNumSet = array_flip(array_map('strtolower', $blNums));

        foreach ($bls as $bl) {
            $bid = $bl->id; $bnum = trim((string)($bl->numero ?? ''));
            if (empty($bl->proveedor_id)) $add('bl_sin_proveedor','bl',$bid,$bnum,'alta','B/L sin proveedor asociado',[]);
            if (empty($bl->cliente_id)) $add('bl_sin_cliente','bl',$bid,$bnum,'media','B/L sin cliente asociado',[]);
            $fact = trim((string)($bl->factura_numero ?? ''));
            if ($fact === '') $add('bl_sin_factura','bl',$bid,$bnum,'media','B/L sin número de factura',[]);
            if (!empty($bl->fecha_embarque) && !empty($bl->fecha_descarga) && strtotime($bl->fecha_descarga) < strtotime($bl->fecha_embarque)) {
                $add('fechas_incoherentes','bl',$bid,$bnum,'alta','Fecha descarga anterior a embarque',['embarque'=>$bl->fecha_embarque,'descarga'=>$bl->fecha_descarga]);
            }
            if (!empty($bl->proveedor_id) && Schema::hasTable('Contratos')) {
                $hasCt = DB::table('Contratos')->where('Id Proveedor', $bl->proveedor_id)->where(function($q){ $q->whereNull('Cancelado')->orWhere('Cancelado',0)->orWhere('Cancelado','0'); })->exists();
                if (!$hasCt) $add('bl_proveedor_sin_contrato','bl',$bid,$bnum,'media','Proveedor del B/L sin contrato activo',['proveedor_id'=>$bl->proveedor_id]);
            }
            if ($fact !== '' && !empty($bl->valor_factura) && !empty($bl->proveedor_id) && Schema::hasTable('Contratos')) {
                $ctVal = DB::table('Contratos')->where('Id Proveedor',$bl->proveedor_id)->where(function($q){ $q->whereNull('Cancelado')->orWhere('Cancelado',0)->orWhere('Cancelado','0'); })->max('Valor Ctto Mon Prov');
                if ($ctVal && (float)$ctVal > 0) {
                    $fv = (float)$bl->valor_factura; $cv = (float)$ctVal;
                    if ($fv > $cv * 1.5) $add('factura_excede_contrato','bl',$bid,$bnum,'alta','Valor factura excede significativamente valor contrato proveedor',['valor_factura'=>$fv,'valor_contrato_ref'=>$cv,'factura'=>$fact]);
                }
            }
        }

        // Facturas duplicadas en BLs
        $factGroups = $bls->filter(fn($b)=>trim((string)($b->factura_numero??''))!=='')
            ->groupBy(fn($b)=>mb_strtolower(trim((string)$b->factura_numero)));
        foreach ($factGroups as $fact => $grp) {
            if ($grp->count() > 1) {
                $ids = $grp->pluck('id')->all();
                foreach ($grp as $b) $add('factura_duplicada','bl',$b->id,$b->numero ?? '', 'alta','Número de factura repetido en múltiples B/L',['factura'=>$b->factura_numero,'bl_ids'=>$ids]);
            }
        }

        // Contenedores cuyo BL no existe
        if (Schema::hasTable('aduana_csv_contenedores')) {
            $conts = DB::table('aduana_csv_contenedores')->whereNotNull('bl')->where('bl','!=','')->limit(1000)->get();
            foreach ($conts as $c) {
                $cbl = mb_strtolower(trim((string)$c->bl));
                if ($cbl !== '' && !isset($blNumSet[$cbl])) {
                    $add('contenedor_bl_inexistente','contenedor',$c->id,$c->numero ?? '', 'media','Contenedor referencia B/L no encontrado en aduana_bills_of_lading',['bl'=>$c->bl]);
                }
                // Importador/naviera inconsistentes
                $imp = trim((string)($c->importador ?? ''));
                $nav = trim((string)($c->naviera ?? ''));
                if ($cbl !== '' && isset($blNumSet[$cbl])) {
                    $blRef = $bls->first(fn($b)=>mb_strtolower(trim((string)($b->numero??'')))===$cbl);
                    if ($blRef) {
                        $blNav = trim((string)($blRef->naviera ?? ''));
                        if ($nav !== '' && $blNav !== '' && mb_strtolower($nav) !== mb_strtolower($blNav)) {
                            $add('naviera_mismatch','contenedor',$c->id,$c->numero ?? '', 'media','Naviera contenedor difiere de B/L',['contenedor_naviera'=>$nav,'bl_naviera'=>$blNav,'bl'=>$c->bl]);
                        }
                        $blImp = trim((string)($blRef->importador ?? $blRef->cliente_nombre ?? ''));
                        if ($imp !== '' && $blImp !== '' && mb_strtolower($imp) !== mb_strtolower($blImp)) {
                            $add('importador_mismatch','contenedor',$c->id,$c->numero ?? '', 'media','Importador contenedor difiere de B/L',['contenedor_importador'=>$imp,'bl_importador'=>$blImp,'bl'=>$c->bl]);
                        }
                    }
                }
            }
        }
        // Contratos: moneda/incoterm/cantidad faltante o incoherente
        if (Schema::hasTable('Contratos')) {
            $cts = DB::table('Contratos')->limit(1000)->get();
            foreach ($cts as $ct) {
                $cid = $ct->{'Id Contrato'} ?? $ct->id ?? null;
                $ref = $ct->{'No Contrato'} ?? $cid;
                $mon = trim((string)($ct->{'Id Moneda'} ?? $ct->moneda ?? ''));
                $inc = trim((string)($ct->{'Id Incoterm'} ?? $ct->incoterm ?? ''));
                $val = (float)($ct->{'Valor Ctto Mon Prov'} ?? $ct->valor ?? 0);
                $cancel = ($ct->Cancelado ?? 0);
                $active = !($cancel==1 || $cancel==='1' || $cancel===true);
                if ($active && $val <= 0) $add('contrato_valor_invalido','contrato',$cid,$ref,'media','Contrato activo con valor <= 0',['valor'=>$val]);
                if ($active && $mon === '') $add('contrato_sin_moneda','contrato',$cid,$ref,'baja','Contrato activo sin moneda',['id'=>$cid]);
                if ($active && $inc === '') $add('contrato_sin_incoterm','contrato',$cid,$ref,'baja','Contrato activo sin incoterm',['id'=>$cid]);
            }
        }

        $now = now();
        foreach ($issues as $i) {
            DB::table('scci_reconciliations')->updateOrInsert(
                ['tipo'=>$i['tipo'],'entidad_tipo'=>$i['entTipo'],'entidad_id'=>$i['entId'],'referencia'=>$i['ref'],'diferencia'=>$i['dif']],
                ['severidad'=>$i['sev'],'detalle'=>json_encode($i['det'],JSON_UNESCAPED_UNICODE),'estado'=>'abierto','updated_at'=>$now,'created_at'=>$now]
            );
        }
        // Obsolete open issues not seen this run remain obsoleto - mark them cerrado? keep obsoleto for audit
        DB::table('scci_reconciliations')->where('estado','obsoleto')->where('updated_at','<',$now->copy()->subSeconds(5))->update(['estado'=>'cerrado','updated_at'=>$now]);

        $summary = [
            'total'=>count($issues),
            'abiertos'=>DB::table('scci_reconciliations')->where('estado','abierto')->count(),
            'por_severidad'=>DB::table('scci_reconciliations')->where('estado','abierto')->selectRaw('severidad,count(*) c')->groupBy('severidad')->pluck('c','severidad')->toArray(),
        ];
        $this->recordLineage('reconciliacion', null, 'scci_reconciliations', 'Cálculo de conciliación automática', $summary);
        return $summary;
    }

    private function ensureReconciliationTable(): void
    {
        if (Schema::hasTable('scci_reconciliations')) return;
        Schema::create('scci_reconciliations', function ($t) {
            $t->id();
            $t->string('tipo', 80);
            $t->string('entidad_tipo', 40);
            $t->unsignedBigInteger('entidad_id')->nullable();
            $t->string('referencia', 120)->nullable();
            $t->string('severidad', 20)->default('media');
            $t->string('diferencia', 255);
            $t->json('detalle')->nullable();
            $t->string('estado', 20)->default('abierto');
            $t->timestamps();
            $t->index(['estado','severidad']);
        });
    }

    /* ===================== TRAZABILIDAD E2E ===================== */
    public function traceEndToEnd(string $tipo, $id): array
    {
        $res = ['solicitudes'=>[],'contratos'=>[],'bls'=>[],'contenedores'=>[],'facturas'=>[],'dossiers'=>[],'custodia'=>[]];
        $tipo = strtolower(trim($tipo)); $id = (string)$id;
        try {
            if ($tipo === 'solicitud' && Schema::hasTable('Solicitudes')) {
                $sol = DB::table('Solicitudes')->where('Id Solicitud', $id)->orWhere('No Solicitud', $id)->first();
                if ($sol) {
                    $res['solicitudes'][] = $sol;
                    $no = $sol->{'No Solicitud'} ?? null;
                    if ($no && Schema::hasTable('Contratos')) {
                        $cts = DB::table('Contratos')->where('No Ctto', 'like', '%'.$no.'%')->limit(20)->get();
                        foreach ($cts as $c) $res['contratos'][] = $c;
                    }
                }
            } elseif ($tipo === 'contrato' && Schema::hasTable('Contratos')) {
                $ct = DB::table('Contratos')->where('Id Ctto', $id)->orWhere('No Ctto', $id)->first();
                if ($ct) { $res['contratos'][] = $ct; $prov = $ct->{'Id Proveedor'} ?? null;
                    if ($prov && Schema::hasTable('aduana_bills_of_lading')) {
                        foreach (DB::table('aduana_bills_of_lading')->where('proveedor_id',$prov)->limit(20)->get() as $b) $res['bls'][]=$b;
                    }
                }
            } elseif ($tipo === 'bl' && Schema::hasTable('aduana_bills_of_lading')) {
                $bl = DB::table('aduana_bills_of_lading')->where('id',$id)->orWhere('numero',$id)->first();
                if ($bl) { $res['bls'][]=$bl;
                    if (!empty($bl->proveedor_id) && Schema::hasTable('Contratos')) {
                        foreach (DB::table('Contratos')->where('Id Proveedor',$bl->proveedor_id)->limit(20)->get() as $c) $res['contratos'][]=$c;
                    }
                }
            }
            $blIds = collect($res['bls'])->pluck('id')->filter()->all();
            $blNums = collect($res['bls'])->map(fn($b)=>$b->numero ?? null)->filter()->all();
            if ($blNums && Schema::hasTable('aduana_csv_contenedores')) {
                foreach (DB::table('aduana_csv_contenedores')->whereIn('bl',$blNums)->limit(30)->get() as $c) $res['contenedores'][]=$c;
            }
            if (Schema::hasTable('aduana_facturas')) {
                $fq = DB::table('aduana_facturas');
                if ($blIds) $fq->whereIn('bill_of_lading_id', $blIds);
                elseif ($blNums) $fq->whereIn('numero', $blNums);
                else $fq->whereRaw('1=0');
                foreach ($fq->limit(30)->get() as $f) $res['facturas'][]=$f;
            } elseif ($blNums) {
                foreach ($res['bls'] as $b) if (!empty($b->factura_numero)) $res['facturas'][] = (object)['numero'=>$b->factura_numero,'bl'=>$b->numero ?? null,'valor'=>$b->valor_factura ?? null];
            }
            $ents = [];
            foreach ($res['solicitudes'] as $x) $ents[]=['solicitud',$x->{'Id Solicitud'} ?? $x->id ?? null];
            foreach ($res['contratos'] as $x) $ents[]=['contrato',$x->{'Id Ctto'} ?? $x->id ?? null];
            foreach ($res['bls'] as $x) $ents[]=['bl',$x->id ?? null];
            foreach ($res['contenedores'] as $x) $ents[]=['contenedor',$x->id ?? null];
            foreach ($res['facturas'] as $x) $ents[]=['factura',$x->id ?? ($x->numero ?? null)];
            if (Schema::hasTable('scci_operation_dossiers')) {
                $dq = DB::table('scci_operation_dossiers')->orderByDesc('id');
                $dq->where(function($qq) use ($ents){ foreach($ents as $e){ if($e[1]) $qq->orWhere(function($q2) use ($e){ $q2->where('entidad_tipo',$e[0])->where('entidad_id',$e[1]); }); } });
                $res['dossiers'] = $dq->limit(40)->get()->all();
            }
            if (Schema::hasTable('scci_custody_chain')) {
                $cq = DB::table('scci_custody_chain')->orderByDesc('id');
                $cq->where(function($qq) use ($ents){ foreach($ents as $e){ if($e[1]) $qq->orWhere(function($q2) use ($e){ $q2->where('entidad_tipo',$e[0])->where('entidad_id',$e[1]); }); } });
                $res['custodia'] = $cq->limit(40)->get()->all();
            }
        } catch (\Throwable $e) { $res['error'] = $e->getMessage(); }
        return $res;
    }

    /* ===================== AUTO-RESOLUCI�N IA ===================== */
    public function autoResolveAlerts(int $limit = 30): array
    {
        if (!Schema::hasTable('scci_predictive_alerts')) return ['procesadas'=>0,'drafts'=>0,'resueltas'=>0,'omitidas'=>0];
        $alerts = DB::table('scci_predictive_alerts')
            ->whereIn('estado', ['abierta', 'en_proceso'])
            ->whereNull('resuelto_en')
            ->orderByDesc('riesgo')->orderByDesc('id')
            ->limit($limit)->get();
        $resolved = 0; $drafts = 0; $skipped = 0;
        foreach ($alerts as $a) {
            $datos = json_decode($a->datos ?: '{}', true) ?: [];
            if (!empty($datos['ia_autoresolve_draft_id'])) { $skipped++; continue; }
            $action = $this->actionForAlert($a);
            $draftId = $this->createDraft($action['draft_tipo'], $action['titulo'], $action['contenido'], [
                'alerta_id' => $a->id, 'tipo_alerta' => $a->tipo, 'riesgo' => $a->riesgo,
                'entidad_tipo' => $a->entidad_tipo, 'entidad_id' => $a->entidad_id,
            ], $a->entidad_tipo, $a->entidad_id);
            $drafts++;
            $estado = $action['auto_cerrar'] ? 'resuelto' : 'en_proceso';
            DB::table('scci_predictive_alerts')->where('id', $a->id)->update([
                'estado' => $estado,
                'resuelto_por' => $action['auto_cerrar'] ? 'IA' : null,
                'resuelto_en' => $action['auto_cerrar'] ? now() : null,
                'notas' => trim(($a->notas ? $a->notas . "\n" : '') . '[IA] ' . $action['nota']),
                'datos' => json_encode(array_merge($datos, [
                    'ia_autoresolve_draft_id' => $draftId,
                    'ia_autoresolve_at' => now()->toIso8601String(),
                    'ia_autoresolve_estado' => $estado,
                ]), JSON_UNESCAPED_UNICODE),
                'updated_at' => now(),
            ]);
            $this->addDossier($a->entidad_tipo ?: 'alerta', $a->entidad_id ?: $a->id, 'ia_autoresolve', [
                'alerta_id' => $a->id, 'draft_id' => $draftId, 'estado' => $estado, 'accion' => $action['nota'],
            ]);
            if ($estado === 'resuelto') $resolved++;
        }
        return ['procesadas' => count($alerts), 'drafts' => $drafts, 'resueltas' => $resolved, 'omitidas' => $skipped];
    }

    private function actionForAlert(object $a): array
    {
        $titulo = (string) $a->titulo;
        $detalle = (string) ($a->detalle ?? '');
        $riesgo = (int) $a->riesgo;
        return match ($a->tipo) {
            'demora' => [
                'draft_tipo' => 'email',
                'titulo' => 'Seguimiento automático por demora: ' . $titulo,
                'contenido' => "Borrador generado por IA.\n\nAsunto: Seguimiento urgente de envío\n\nHola,\n\nDetectamos un posible riesgo de demora ({$riesgo}%): {$titulo}.\nDetalle: {$detalle}\n\nSolicitamos confirmar: estado actual, fecha estimada de llegada, causa del retraso y acciones correctivas.\n\nQuedamos atentos.\nSCCI / IA",
                'nota' => 'Se generó borrador de seguimiento al proveedor/logística. Requiere revisión y envío por el usuario.',
                'auto_cerrar' => false,
            ],
            'sobrecosto' => [
                'draft_tipo' => 'otro',
                'titulo' => 'Revisión automática de sobrecosto: ' . $titulo,
                'contenido' => "Borrador generado por IA.\n\nSe detectó riesgo de sobrecosto ({$riesgo}%).\n{$detalle}\n\nAcciones sugeridas:\n1. Solicitar desglose actualizado de costos.\n2. Comparar con proveedores alternativos.\n3. Simular landed cost antes de comprometer.\n4. Negociar descuento o condiciones.\n\nPreparado por IA para aprobación humana.",
                'nota' => 'Se generó borrador de análisis/negociación de sobrecosto. Requiere aprobación humana antes de actuar.',
                'auto_cerrar' => false,
            ],
            'ruptura_stock' => [
                'draft_tipo' => 'rfq',
                'titulo' => 'Solicitud preventiva por ruptura: ' . $titulo,
                'contenido' => "Borrador generado por IA.\n\nRiesgo de ruptura de stock ({$riesgo}%).\n{$detalle}\n\nAcción sugerida: iniciar RFQ o solicitud de compra preventiva, validar stock de seguridad y confirmar lead time con proveedor.\n\nBorrador listo para revisión.",
                'nota' => 'Se generó borrador preventivo de RFQ/compra. Requiere validación del usuario.',
                'auto_cerrar' => false,
            ],
            'excepcion', 'compliance' => [
                'draft_tipo' => 'otro',
                'titulo' => 'Acción correctiva automática: ' . $titulo,
                'contenido' => "Borrador generado por IA.\n\nSe detectó excepción/compliance ({$riesgo}%).\n{$detalle}\n\nAcciones sugeridas: revisar evidencia, asignar responsable, definir fecha compromiso y registrar cierre en el dossier.",
                'nota' => 'Se generó borrador de acción correctiva. Requiere responsable y aprobación.',
                'auto_cerrar' => false,
            ],
            default => [
                'draft_tipo' => 'otro',
                'titulo' => 'Acción IA: ' . $titulo,
                'contenido' => "Borrador generado por IA para la alerta: {$titulo}.\n{$detalle}\nRiesgo: {$riesgo}%.",
                'nota' => 'Se generó borrador IA para revisión.',
                'auto_cerrar' => false,
            ],
        };
    }
}
