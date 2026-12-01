<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $make = function (string $t, callable $fn) { if (!Schema::hasTable($t)) Schema::create($t, $fn); };

        $make('scci_hs_codes', function (Blueprint $t) {
            $t->id(); $t->string('codigo', 20)->unique(); $t->string('descripcion', 200);
            $t->decimal('arancel_cuc', 8, 4)->default(0); $t->decimal('arancel_cup', 8, 4)->default(0);
            $t->string('keywords', 300)->nullable(); $t->boolean('activo')->default(true); $t->timestamps();
        });
        $make('scci_trade_assessments', function (Blueprint $t) {
            $t->id(); $t->string('tipo', 40); $t->unsignedBigInteger('referencia_id')->nullable();
            $t->string('descripcion', 250); $t->unsignedBigInteger('hs_code_id')->nullable();
            $t->string('pais_origen', 80)->nullable(); $t->string('criterio_origen', 120)->nullable();
            $t->decimal('valor_cuc', 15, 2)->default(0); $t->decimal('arancel', 15, 2)->default(0);
            $t->decimal('impuestos', 15, 2)->default(0); $t->decimal('landed_cost', 15, 2)->default(0);
            $t->text('decision')->nullable(); $t->string('usuario', 50)->nullable(); $t->timestamps();
        });
        $make('scci_sanction_entries', function (Blueprint $t) {
            $t->id(); $t->string('nombre', 200); $t->string('tipo', 40)->default('entidad');
            $t->string('lista', 80)->nullable(); $t->boolean('activo')->default(true);
            $t->string('notas', 250)->nullable(); $t->timestamps();
            $t->index('nombre', 'idx_sccise_nombre');
        });
        $make('scci_sanction_screens', function (Blueprint $t) {
            $t->id(); $t->string('nombre', 200); $t->string('tipo', 40);
            $t->unsignedBigInteger('referencia_id')->nullable(); $t->string('resultado', 20);
            $t->string('coincidencia', 200)->nullable(); $t->string('usuario', 50)->nullable(); $t->timestamps();
        });
        $make('scci_trade_licenses', function (Blueprint $t) {
            $t->id(); $t->string('numero', 60); $t->string('tipo', 60); $t->string('pais', 80)->nullable();
            $t->string('entidad', 150)->nullable(); $t->date('fecha_emision')->nullable();
            $t->date('fecha_vencimiento')->nullable(); $t->string('estado', 20)->default('vigente');
            $t->string('documento', 255)->nullable(); $t->timestamps();
            $t->index('fecha_vencimiento', 'idx_sccitl_vence');
        });
        $make('scci_contract_obligations', function (Blueprint $t) {
            $t->id(); $t->unsignedBigInteger('contrato_id'); $t->string('titulo', 200);
            $t->text('descripcion')->nullable(); $t->string('responsable', 80)->nullable();
            $t->date('fecha_limite')->nullable(); $t->integer('dias_recordatorio')->default(15);
            $t->string('estado', 20)->default('pendiente'); $t->string('evidencia', 255)->nullable();
            $t->timestamp('completada_en')->nullable(); $t->timestamps();
            $t->index('contrato_id', 'idx_scciob_ctto'); $t->index('estado', 'idx_scciob_estado');
        });
        $make('scci_contract_renewals', function (Blueprint $t) {
            $t->id(); $t->unsignedBigInteger('contrato_id'); $t->date('fecha_renovacion')->nullable();
            $t->integer('preaviso_dias')->default(30); $t->string('estado', 20)->default('pendiente');
            $t->text('notas')->nullable(); $t->timestamps();
        });
        $make('scci_purchase_orders', function (Blueprint $t) {
            $t->id(); $t->string('numero', 40)->unique(); $t->unsignedBigInteger('solicitud_id')->nullable();
            $t->unsignedBigInteger('contrato_id')->nullable(); $t->unsignedBigInteger('proveedor_id')->nullable();
            $t->date('fecha'); $t->string('estado', 20)->default('pendiente'); $t->string('moneda', 10)->default('CUC');
            $t->decimal('total', 15, 2)->default(0); $t->text('notas')->nullable(); $t->timestamps();
        });
        $make('scci_po_items', function (Blueprint $t) {
            $t->id(); $t->unsignedBigInteger('po_id'); $t->string('producto', 200);
            $t->decimal('cantidad', 12, 3)->default(0); $t->decimal('precio', 15, 2)->default(0);
            $t->string('unidad', 20)->nullable(); $t->timestamps(); $t->index('po_id', 'idx_sccipoip_po');
        });
        $make('scci_goods_receipts', function (Blueprint $t) {
            $t->id(); $t->unsignedBigInteger('po_id'); $t->date('fecha');
            $t->string('recibido_por', 80)->nullable(); $t->text('notas')->nullable(); $t->timestamps();
        });
        $make('scci_gr_items', function (Blueprint $t) {
            $t->id(); $t->unsignedBigInteger('receipt_id'); $t->unsignedBigInteger('po_item_id');
            $t->decimal('cantidad', 12, 3)->default(0); $t->timestamps();
        });
        $make('scci_invoices', function (Blueprint $t) {
            $t->id(); $t->string('numero', 60); $t->unsignedBigInteger('proveedor_id')->nullable();
            $t->unsignedBigInteger('po_id')->nullable(); $t->unsignedBigInteger('receipt_id')->nullable();
            $t->date('fecha'); $t->decimal('valor', 15, 2)->default(0); $t->string('moneda', 10)->default('CUC');
            $t->string('estado', 20)->default('pendiente'); $t->string('archivo', 255)->nullable(); $t->timestamps();
        });
        $make('scci_invoice_exceptions', function (Blueprint $t) {
            $t->id(); $t->unsignedBigInteger('invoice_id'); $t->string('tipo', 60);
            $t->decimal('diferencia', 15, 2)->default(0); $t->string('estado', 20)->default('pendiente');
            $t->string('resuelto_por', 50)->nullable(); $t->text('notas')->nullable(); $t->timestamps();
        });
        $make('scci_rfq_events', function (Blueprint $t) {
            $t->id(); $t->string('numero', 40)->unique(); $t->string('titulo', 200);
            $t->string('categoria', 100)->nullable(); $t->date('fecha_limite')->nullable();
            $t->string('estado', 20)->default('abierto'); $t->text('descripcion')->nullable();
            $t->string('creado_por', 50)->nullable(); $t->timestamps();
        });
        $make('scci_rfq_bids', function (Blueprint $t) {
            $t->id(); $t->unsignedBigInteger('event_id'); $t->unsignedBigInteger('proveedor_id')->nullable();
            $t->string('proveedor', 200)->nullable(); $t->decimal('precio', 15, 2)->default(0);
            $t->string('moneda', 10)->default('CUC'); $t->integer('plazo_dias')->default(0);
            $t->integer('calidad')->default(50); $t->integer('riesgo')->default(50);
            $t->decimal('puntaje', 8, 2)->default(0); $t->boolean('ganador')->default(false);
            $t->text('notas')->nullable(); $t->timestamps(); $t->index('event_id', 'idx_sccirfb_event');
        });
        $make('scci_supplier_profiles', function (Blueprint $t) {
            $t->id(); $t->unsignedBigInteger('proveedor_id')->unique(); $t->string('nivel_riesgo', 20)->default('bajo');
            $t->string('estado', 20)->default('registro'); $t->string('pais', 80)->nullable();
            $t->string('certificaciones', 250)->nullable(); $t->date('ultima_revision')->nullable();
            $t->timestamp('fecha_alta')->nullable(); $t->timestamps();
        });
        $make('scci_risk_findings', function (Blueprint $t) {
            $t->id(); $t->unsignedBigInteger('proveedor_id'); $t->string('tipo', 80);
            $t->string('severidad', 20)->default('media'); $t->string('hallazgo', 250);
            $t->string('estado', 20)->default('abierto'); $t->date('fecha')->nullable();
            $t->string('evidencia', 255)->nullable(); $t->timestamps();
            $t->index('proveedor_id', 'idx_sccirf_prov');
        });
        $make('scci_workflow_rules', function (Blueprint $t) {
            $t->id(); $t->string('modulo', 60); $t->string('campo', 60)->default('valor');
            $t->string('operador', 10)->default('>='); $t->decimal('valor', 15, 2)->default(0);
            $t->string('aprobador', 80); $t->integer('orden')->default(1); $t->boolean('activo')->default(true); $t->timestamps();
        });
        $make('scci_workflow_delegations', function (Blueprint $t) {
            $t->id(); $t->string('usuario', 50); $t->string('delegado', 50);
            $t->date('desde'); $t->date('hasta'); $t->boolean('activo')->default(true); $t->timestamps();
        });
        $make('scci_workflow_tasks', function (Blueprint $t) {
            $t->id(); $t->string('modulo', 60); $t->unsignedBigInteger('referencia_id')->nullable();
            $t->string('titulo', 200); $t->string('aprobador', 50)->nullable();
            $t->string('estado', 20)->default('pendiente'); $t->date('fecha_limite')->nullable();
            $t->boolean('recordatorio_enviado')->default(false); $t->text('notas')->nullable(); $t->timestamps();
            $t->index('estado', 'idx_scciwft_estado');
        });
        $make('scci_spend_categories', function (Blueprint $t) {
            $t->id(); $t->string('codigo', 30)->unique(); $t->string('nombre', 150);
            $t->unsignedBigInteger('padre_id')->nullable(); $t->timestamps();
        });
        $make('scci_supplier_spend', function (Blueprint $t) {
            $t->id(); $t->unsignedBigInteger('proveedor_id'); $t->unsignedBigInteger('categoria_id')->nullable();
            $t->integer('anio'); $t->integer('mes'); $t->decimal('valor', 18, 2)->default(0);
            $t->string('moneda', 10)->default('CUC'); $t->unsignedBigInteger('contrato_id')->nullable(); $t->timestamps();
            $t->index(['anio', 'mes'], 'idx_sccisp_periodo');
        });

        // Catálogo inicial de HS (a revisar por el área técnica).
        foreach ([
            ['8482.30', 'Rodamientos de bolas', 5.0, 10.0, 'rodamiento bearing balinera'],
            ['7308.90', 'Estructuras y perfiles de acero', 8.0, 15.0, 'acero perfil chapa viga estructura'],
            ['3926.90', 'Artículos de plástico', 10.0, 20.0, 'plastico plastic pv c PVC'],
            ['8517.62', 'Equipos de comunicación', 5.0, 12.0, 'comunicacion telefonia radio modem'],
            ['8708.99', 'Repuestos de automóvil', 8.0, 15.0, 'repuesto automotriz automovil neumatico bateria'],
            ['8421.99', 'Maquinaria y repuestos industriales', 6.0, 12.0, 'maquinaria bomba motor repuesto industrial'],
            ['9403.00', 'Muebles', 15.0, 25.0, 'mueble silla mesa escritorio'],
            ['4819.00', 'Envases y embalajes', 10.0, 20.0, 'envase embalaje caja papel carton'],
        ] as $h) {
            if (!DB::table('scci_hs_codes')->where('codigo', $h[0])->exists()) {
                DB::table('scci_hs_codes')->insert([
                    'codigo' => $h[0], 'descripcion' => $h[1], 'arancel_cuc' => $h[2],
                    'arancel_cup' => $h[3], 'keywords' => $h[4],
                    'created_at' => now(), 'updated_at' => now(),
                ]);
            }
        }
        foreach ([
            ['GEN', 'General'], ['MAT', 'Materiales de construcción'], ['MET', 'Metales y acero'],
            ['MAQ', 'Maquinaria y repuestos'], ['ELE', 'Electricidad y electrónica'], ['QUIM', 'Químicos y pinturas'],
            ['ALI', 'Alimentos'], ['AUT', 'Automotriz'], ['TEXT', 'Textil y empaque'], ['SERV', 'Servicios'],
        ] as $c) {
            if (!DB::table('scci_spend_categories')->where('codigo', $c[0])->exists()) {
                DB::table('scci_spend_categories')->insert([
                    'codigo' => $c[0], 'nombre' => $c[1], 'created_at' => now(), 'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        foreach ([
            'scci_supplier_spend','scci_spend_categories','scci_workflow_tasks','scci_workflow_delegations',
            'scci_workflow_rules','scci_risk_findings','scci_supplier_profiles','scci_rfq_bids','scci_rfq_events',
            'scci_invoice_exceptions','scci_invoices','scci_gr_items','scci_goods_receipts','scci_po_items',
            'scci_purchase_orders','scci_contract_renewals','scci_contract_obligations','scci_trade_licenses',
            'scci_sanction_screens','scci_sanction_entries','scci_trade_assessments','scci_hs_codes',
        ] as $t) Schema::dropIfExists($t);
    }
};
