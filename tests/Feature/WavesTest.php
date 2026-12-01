<?php

namespace Tests\Feature;

use App\Services\ContractLifecycleService;
use App\Services\ProcurementService;
use App\Services\TradeComplianceService;
use App\Services\WorkflowService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class WavesTest extends TestCase
{
    use DatabaseTransactions;

    public function test_clasifica_y_calcula_costo_de_importacion(): void
    {
        $r = app(TradeComplianceService::class)->assess([
            'descripcion' => 'Rodamientos de bolas para motor', 'valor_cuc' => 1000,
            'pais_origen' => 'Russia',
        ], 'test');
        $this->assertSame('8482.30', $r['hs']);
        $this->assertSame(50.0, (float) $r['arancel']);
        $this->assertSame(1155.0, (float) $r['landed_cost']);
    }

    public function test_cribado_detecta_coincidencia_en_lista_local(): void
    {
        DB::table('scci_sanction_entries')->insert([
            'nombre' => 'PRUEBA SANCIONADA', 'tipo' => 'entidad', 'lista' => 'PRUEBA',
            'created_at' => now(), 'updated_at' => now(),
        ]);
        $r = app(TradeComplianceService::class)->screen('Compania Prueba Sancionada SA', 'proveedor', null, 'test');
        $this->assertSame('alerta', $r['resultado']);
    }

    public function test_matching_3_vias_crea_excepcion(): void
    {
        $p = app(ProcurementService::class);
        $po = $p->crearOrden([
            'proveedor_id' => 1,
            'items' => [['producto' => 'Rodamiento', 'cantidad' => 10, 'precio' => 100]],
        ], 'test');
        $poItem = DB::table('scci_po_items')->where('po_id', $po)->value('id');
        $p->recibir(['po_id' => $po, 'items' => [$poItem => 10]]);
        $inv = DB::table('scci_invoices')->insertGetId([
            'numero' => 'F-TEST-' . uniqid(), 'po_id' => $po, 'fecha' => now()->toDateString(),
            'valor' => 1500, 'created_at' => now(), 'updated_at' => now(),
        ]);
        $r = $p->matching($inv);
        $this->assertSame('excepcion', $r['estado']);
        $this->assertSame(500.0, (float) $r['diferencia']);
    }

    public function test_evaluacion_de_ofertas_designa_ganador(): void
    {
        $evento = DB::table('scci_rfq_events')->insertGetId([
            'numero' => 'RFQ-TEST-' . uniqid(), 'titulo' => 'Prueba', 'estado' => 'abierto',
            'created_at' => now(), 'updated_at' => now(),
        ]);
        foreach ([['A', 100], ['B', 120]] as $b) {
            DB::table('scci_rfq_bids')->insert([
                'event_id' => $evento, 'proveedor' => $b[0], 'precio' => $b[1],
                'plazo_dias' => 10, 'calidad' => 80, 'riesgo' => 20,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
        $r = app(ProcurementService::class)->evaluarOfertas($evento);
        $this->assertNotNull($r['ganador_id']);
        $this->assertSame('adjudicado', DB::table('scci_rfq_events')->where('id', $evento)->value('estado'));
    }

    public function test_delegacion_y_regla_de_aprobacion(): void
    {
        DB::table('scci_workflow_rules')->insert([
            'modulo' => 'compras', 'valor' => 1000, 'aprobador' => 'jefe', 'orden' => 1,
            'created_at' => now(), 'updated_at' => now(),
        ]);
        $w = app(WorkflowService::class);
        $this->assertSame('jefe', $w->aprobador('compras', 1500, 'usuario'));
        DB::table('scci_workflow_delegations')->insert([
            'usuario' => 'jefe', 'delegado' => 'suplente', 'desde' => now()->subDay()->toDateString(),
            'hasta' => now()->addDay()->toDateString(), 'created_at' => now(), 'updated_at' => now(),
        ]);
        $this->assertSame('jefe', $w->aprobador('compras', 1500, 'usuario'));
        $this->assertSame('suplente', $w->aprobador('compras', 1500, 'jefe'));
    }

    public function test_obligacion_se_marca_completada(): void
    {
        $id = DB::table('scci_contract_obligations')->insertGetId([
            'contrato_id' => 1, 'titulo' => 'Entregar certificado', 'estado' => 'pendiente',
            'created_at' => now(), 'updated_at' => now(),
        ]);
        $this->assertTrue(app(ContractLifecycleService::class)->completar($id, 'certificado.pdf', 'test'));
        $this->assertSame('completada', DB::table('scci_contract_obligations')->where('id', $id)->value('estado'));
    }
}
