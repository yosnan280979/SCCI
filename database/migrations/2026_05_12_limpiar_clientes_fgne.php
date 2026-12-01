<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('clientes_fgne')) return;
        Schema::table('clientes_fgne', function (Blueprint $table) {
            // Eliminar columnas duplicadas o sobrantes
            $columnsToDrop = [
                'representante',                // duplicado de representacion
                'actualizacion',                // viejo campo string
                'fecha_actualizacion',          // ya tenemos fecha_actualizacion_obsoleta
                'fecha_consignacion',           // reemplazado por fecha_ctto_consignacion
                'ctto_inbond',                  // reemplazado por ctto_in_bond
                'fecha_inbond',                 // reemplazado por fecha_ctto_in_bond
                'fecha_actualizacion_obsoleta', // ya no hace falta
                'actualiz_obsoleto',            // ya no hace falta
            ];

            foreach ($columnsToDrop as $col) {
                if (Schema::hasColumn('clientes_fgne', $col)) {
                    $table->dropColumn($col);
                }
            }

            // Añadir columnas faltantes (si no existen)
            if (!Schema::hasColumn('clientes_fgne', 'no_registro')) {
                $table->integer('no_registro')->nullable()->after('id');
            }
            if (!Schema::hasColumn('clientes_fgne', 'ci_representante')) {
                $table->string('ci_representante', 50)->nullable()->after('representacion');
            }
            // Asegurar que existan las nuevas
            if (!Schema::hasColumn('clientes_fgne', 'actualiz_fecha')) {
                $table->date('actualiz_fecha')->nullable()->after('ficha');
            }
            if (!Schema::hasColumn('clientes_fgne', 'actualiz_fecha2')) {
                $table->date('actualiz_fecha2')->nullable()->after('actualiz_fecha');
            }
            if (!Schema::hasColumn('clientes_fgne', 'fecha_referencia')) {
                $table->string('fecha_referencia', 50)->nullable()->after('bases_generales');
            }
            if (!Schema::hasColumn('clientes_fgne', 'actualizacion_referencia')) {
                $table->string('actualizacion_referencia', 50)->nullable()->after('fecha_referencia');
            }
            if (!Schema::hasColumn('clientes_fgne', 'actualizacion_referencia2')) {
                $table->string('actualizacion_referencia2', 50)->nullable()->after('actualizacion_referencia');
            }
            if (!Schema::hasColumn('clientes_fgne', 'fecha_ctto_consignacion')) {
                $table->date('fecha_ctto_consignacion')->nullable()->after('ctto_consignacion');
            }
            if (!Schema::hasColumn('clientes_fgne', 'ctto_in_bond')) {
                $table->string('ctto_in_bond', 50)->nullable()->after('fecha_ctto_consignacion');
            }
            if (!Schema::hasColumn('clientes_fgne', 'fecha_ctto_in_bond')) {
                $table->date('fecha_ctto_in_bond')->nullable()->after('ctto_in_bond');
            }
        });
    }

    public function down()
    {
        if (!Schema::hasTable('clientes_fgne')) return;
        Schema::table('clientes_fgne', function (Blueprint $table) {
            // Opcional: restaurar las columnas eliminadas
            if (!Schema::hasColumn('clientes_fgne', 'representante')) {
                $table->string('representante')->nullable();
            }
            if (!Schema::hasColumn('clientes_fgne', 'actualizacion')) {
                $table->string('actualizacion')->nullable();
            }
            if (!Schema::hasColumn('clientes_fgne', 'fecha_actualizacion')) {
                $table->date('fecha_actualizacion')->nullable();
            }
            if (!Schema::hasColumn('clientes_fgne', 'fecha_consignacion')) {
                $table->date('fecha_consignacion')->nullable();
            }
            if (!Schema::hasColumn('clientes_fgne', 'ctto_inbond')) {
                $table->string('ctto_inbond')->nullable();
            }
            if (!Schema::hasColumn('clientes_fgne', 'fecha_inbond')) {
                $table->date('fecha_inbond')->nullable();
            }
            // No restauramos las obsoletas
        });
    }
};