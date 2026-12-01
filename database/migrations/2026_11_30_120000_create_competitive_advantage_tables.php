<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $make = function (string $t, callable $fn) { if (!Schema::hasTable($t)) Schema::create($t, $fn); };

        // 1) Inteligencia predictiva
        $make('scci_predictive_alerts', function (Blueprint $t) {
            $t->id();
            $t->string('tipo', 40); // demora, sobrecosto, ruptura_stock
            $t->string('entidad_tipo', 60)->nullable();
            $t->unsignedBigInteger('entidad_id')->nullable();
            $t->string('titulo', 200);
            $t->text('detalle')->nullable();
            $t->decimal('riesgo', 5, 2)->default(0); // 0-100
            $t->date('fecha_prevista')->nullable();
            $t->string('estado', 20)->default('abierta'); // abierta, atendida, descartada
            $t->json('datos')->nullable();
            $t->timestamps();
            $t->index(['tipo','estado'], 'idx_sccipa_tipo_estado');
        });
        $make('scci_demand_signals', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('producto_id')->nullable();
            $t->string('producto', 200)->nullable();
            $t->integer('anio');
            $t->integer('mes');
            $t->decimal('consumo', 14, 2)->default(0);
            $t->decimal('en_transito', 14, 2)->default(0);
            $t->decimal('stock', 14, 2)->default(0);
            $t->decimal('lead_time_dias', 8, 2)->default(0);
            $t->timestamps();
            $t->index(['anio','mes'], 'idx_sccids_periodo');
        });

        // 2) Portal de proveedores
        $make('scci_supplier_portal_users', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('proveedor_id')->index();
            $t->string('nombre', 150);
            $t->string('email', 150)->unique();
            $t->string('password');
            $t->boolean('activo')->default(true);
            $t->string('token', 100)->nullable()->index();
            $t->timestamp('ultimo_acceso')->nullable();
            $t->timestamps();
        });
        $make('scci_supplier_portal_rfq_quotes', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('rfq_event_id')->index();
            $t->unsignedBigInteger('proveedor_id')->index();
            $t->unsignedBigInteger('portal_user_id')->nullable();
            $t->decimal('precio', 15, 2)->default(0);
            $t->string('moneda', 10)->default('USD');
            $t->integer('plazo_dias')->nullable();
            $t->text('condiciones')->nullable();
            $t->string('estado', 20)->default('enviada'); // enviada, aceptada, rechazada
            $t->timestamps();
        });
        $make('scci_supplier_portal_docs', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('proveedor_id')->index();
            $t->unsignedBigInteger('portal_user_id')->nullable();
            $t->string('tipo', 60);
            $t->string('nombre', 200);
            $t->string('archivo', 255);
            $t->string('estado', 20)->default('recibido');
            $t->timestamps();
        });

        // 3) Integraciones y ecosistema
        $make('scci_integrations', function (Blueprint $t) {
            $t->id();
            $t->string('nombre', 120);
            $t->string('tipo', 40); // contabilidad, erp, banca, email, storage
            $t->string('direccion', 20)->default('bidireccional');
            $t->string('endpoint', 255)->nullable();
            $t->text('config')->nullable(); // json cifrado/oculto en vista
            $t->boolean('activo')->default(true);
            $t->timestamp('ultima_sync')->nullable();
            $t->timestamps();
        });
        $make('scci_integration_events', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('integration_id')->nullable()->index();
            $t->string('direccion', 20); // in/out
            $t->string('evento', 80);
            $t->string('estado', 20)->default('ok');
            $t->text('payload')->nullable();
            $t->text('respuesta')->nullable();
            $t->timestamps();
        });
        $make('scci_custody_chain', function (Blueprint $t) {
            $t->id();
            $t->string('entidad_tipo', 60);
            $t->unsignedBigInteger('entidad_id');
            $t->string('accion', 80); // creado, firmado, verificado, enviado
            $t->string('hash', 128)->nullable();
            $t->string('usuario', 80)->nullable();
            $t->text('metadatos')->nullable();
            $t->timestamps();
            $t->index(['entidad_tipo','entidad_id'], 'idx_sccicc_entidad');
        });

        // 4) Ejecución operativa móvil/offline
        $make('scci_field_operations', function (Blueprint $t) {
            $t->id();
            $t->string('tipo', 40); // inspeccion, recepcion, incidencia
            $t->string('referencia_tipo', 60)->nullable();
            $t->unsignedBigInteger('referencia_id')->nullable();
            $t->string('titulo', 200);
            $t->text('descripcion')->nullable();
            $t->string('estado', 20)->default('abierta');
            $t->string('reportado_por', 80)->nullable();
            $t->decimal('lat', 10, 7)->nullable();
            $t->decimal('lng', 10, 7)->nullable();
            $t->timestamp('sincronizado_en')->nullable();
            $t->timestamps();
            $t->index(['tipo','estado'], 'idx_sccifo_tipo_estado');
        });
        $make('scci_field_photos', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('field_operation_id')->index();
            $t->string('archivo', 255);
            $t->string('nota', 255)->nullable();
            $t->timestamps();
        });
        $make('scci_traceability_scans', function (Blueprint $t) {
            $t->id();
            $t->string('codigo', 120);
            $t->string('tipo_codigo', 20)->default('qr'); // qr, barcode
            $t->string('entidad_tipo', 60)->nullable();
            $t->unsignedBigInteger('entidad_id')->nullable();
            $t->string('accion', 60)->nullable();
            $t->string('usuario', 80)->nullable();
            $t->json('contexto')->nullable();
            $t->timestamps();
            $t->index('codigo', 'idx_sccits_codigo');
        });

        // 5) Cumplimiento y confianza
        $make('scci_compliance_rules', function (Blueprint $t) {
            $t->id();
            $t->string('nombre', 150);
            $t->string('objeto', 60); // compra, proveedor, producto, pais
            $t->string('campo', 60);
            $t->string('operador', 20); // eq, neq, gt, lt, in, contains
            $t->string('valor', 255);
            $t->string('accion', 30)->default('bloquear'); // bloquear, avisar, aprobar
            $t->boolean('activo')->default(true);
            $t->text('mensaje')->nullable();
            $t->timestamps();
        });
        $make('scci_compliance_checks', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('rule_id')->nullable()->index();
            $t->string('entidad_tipo', 60);
            $t->unsignedBigInteger('entidad_id')->nullable();
            $t->string('resultado', 20); // ok, alerta, bloqueo
            $t->text('detalle')->nullable();
            $t->string('usuario', 80)->nullable();
            $t->timestamps();
        });
        $make('scci_operation_dossiers', function (Blueprint $t) {
            $t->id();
            $t->string('entidad_tipo', 60);
            $t->unsignedBigInteger('entidad_id');
            $t->string('evento', 120);
            $t->string('usuario', 80)->nullable();
            $t->string('documento', 255)->nullable();
            $t->json('datos')->nullable();
            $t->timestamps();
            $t->index(['entidad_tipo','entidad_id'], 'idx_scciod_entidad');
        });
        $make('scci_landed_cost_simulations', function (Blueprint $t) {
            $t->id();
            $t->string('nombre', 150);
            $t->unsignedBigInteger('producto_id')->nullable();
            $t->string('pais_origen', 80)->nullable();
            $t->string('incoterm', 20)->nullable();
            $t->decimal('valor_mercancia', 15, 2)->default(0);
            $t->decimal('flete', 15, 2)->default(0);
            $t->decimal('seguro', 15, 2)->default(0);
            $t->decimal('arancel', 15, 2)->default(0);
            $t->decimal('impuestos', 15, 2)->default(0);
            $t->decimal('otros', 15, 2)->default(0);
            $t->decimal('total', 15, 2)->default(0);
            $t->json('detalle')->nullable();
            $t->string('creado_por', 80)->nullable();
            $t->timestamps();
        });

        // 6) Automatización con control humano
        $make('scci_ai_drafts', function (Blueprint $t) {
            $t->id();
            $t->string('tipo', 40); // rfq, email, orden, hs, expediente
            $t->string('entidad_tipo', 60)->nullable();
            $t->unsignedBigInteger('entidad_id')->nullable();
            $t->string('titulo', 200);
            $t->longText('contenido')->nullable();
            $t->json('datos')->nullable();
            $t->string('estado', 20)->default('pendiente'); // pendiente, aprobado, rechazado
            $t->string('creado_por', 80)->nullable();
            $t->string('aprobado_por', 80)->nullable();
            $t->timestamp('aprobado_en')->nullable();
            $t->timestamps();
            $t->index(['tipo','estado'], 'idx_scciad_tipo_estado');
        });
        $make('scci_exception_playbooks', function (Blueprint $t) {
            $t->id();
            $t->string('nombre', 150);
            $t->string('disparador', 80); // falta_documento, subida_precio, cambio_eta, riesgo_proveedor
            $t->boolean('activo')->default(true);
            $t->json('acciones')->nullable(); // [{tipo,config}]
            $t->timestamps();
        });
        $make('scci_exception_events', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('playbook_id')->nullable()->index();
            $t->string('disparador', 80);
            $t->string('entidad_tipo', 60)->nullable();
            $t->unsignedBigInteger('entidad_id')->nullable();
            $t->string('estado', 20)->default('abierta');
            $t->text('detalle')->nullable();
            $t->json('acciones_ejecutadas')->nullable();
            $t->timestamps();
        });

        // 7) Ventaja de datos
        $make('scci_data_quality_scores', function (Blueprint $t) {
            $t->id();
            $t->string('entidad_tipo', 60);
            $t->unsignedBigInteger('entidad_id')->nullable();
            $t->string('campo', 80)->nullable();
            $t->decimal('score', 5, 2)->default(100);
            $t->json('issues')->nullable();
            $t->timestamps();
            $t->index(['entidad_tipo','entidad_id'], 'idx_sccidq_entidad');
        });
        $make('scci_data_lineage', function (Blueprint $t) {
            $t->id();
            $t->string('entidad_tipo', 60);
            $t->unsignedBigInteger('entidad_id')->nullable();
            $t->string('fuente', 120);
            $t->string('transformacion', 120)->nullable();
            $t->string('usuario', 80)->nullable();
            $t->json('detalle')->nullable();
            $t->timestamps();
        });
        $make('scci_benchmarks', function (Blueprint $t) {
            $t->id();
            $t->string('categoria', 80);
            $t->string('clave', 120);
            $t->decimal('valor', 18, 4)->default(0);
            $t->string('unidad', 30)->nullable();
            $t->integer('muestras')->default(0);
            $t->json('detalle')->nullable();
            $t->timestamps();
            $t->index(['categoria','clave'], 'idx_sccibm_cat_clave');
        });
    }

    public function down(): void
    {
        foreach ([
            'scci_benchmarks','scci_data_lineage','scci_data_quality_scores',
            'scci_exception_events','scci_exception_playbooks','scci_ai_drafts',
            'scci_landed_cost_simulations','scci_operation_dossiers','scci_compliance_checks','scci_compliance_rules',
            'scci_traceability_scans','scci_field_photos','scci_field_operations',
            'scci_custody_chain','scci_integration_events','scci_integrations',
            'scci_supplier_portal_docs','scci_supplier_portal_rfq_quotes','scci_supplier_portal_users',
            'scci_demand_signals','scci_predictive_alerts',
        ] as $t) Schema::dropIfExists($t);
    }
};
