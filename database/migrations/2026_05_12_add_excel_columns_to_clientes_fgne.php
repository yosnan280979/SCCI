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
            // 1️⃣ Añadir columnas básicas que podrían faltar (sin 'after' para evitar errores)
            if (!Schema::hasColumn('clientes_fgne', 'representacion')) {
                $table->string('representacion', 255)->nullable();
            }
            // (Si faltan otras, añádelas aquí)

            // 2️⃣ Nuevas columnas del Excel (después de las columnas existentes)
            if (!Schema::hasColumn('clientes_fgne', 'ci_representante')) {
                $table->string('ci_representante', 50)->nullable()->after('representacion');
            }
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

            // 3️⃣ Campos obsoletos (opcional, para preservar datos antiguos)
            if (Schema::hasColumn('clientes_fgne', 'actualiz') && !Schema::hasColumn('clientes_fgne', 'actualiz_obsoleto')) {
                $table->string('actualiz_obsoleto')->nullable();
            }
            if (Schema::hasColumn('clientes_fgne', 'fecha_actualizacion') && !Schema::hasColumn('clientes_fgne', 'fecha_actualizacion_obsoleta')) {
                $table->date('fecha_actualizacion_obsoleta')->nullable();
            }
        });
    }

    public function down()
    {
        if (!Schema::hasTable('clientes_fgne')) return;
        Schema::table('clientes_fgne', function (Blueprint $table) {
            $table->dropColumn([
                'ci_representante',
                'actualiz_fecha',
                'actualiz_fecha2',
                'fecha_referencia',
                'actualizacion_referencia',
                'actualizacion_referencia2',
                'actualiz_obsoleto',
                'fecha_actualizacion_obsoleta',
            ]);
        });
    }
};