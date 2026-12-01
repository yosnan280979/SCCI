<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('clientes_estatales')) return;
        Schema::table('clientes_estatales', function (Blueprint $table) {
            // Agregar columnas que están en el Excel pero faltan en la BD
            if (!Schema::hasColumn('clientes_estatales', 'no_cons')) {
                $table->integer('no_cons')->nullable()->after('id');
            }
            if (!Schema::hasColumn('clientes_estatales', 'resolucion_creacion')) {
                $table->string('resolucion_creacion')->nullable()->after('codigo_reeup');
            }
            if (!Schema::hasColumn('clientes_estatales', 'resolucion_director')) {
                $table->string('resolucion_director')->nullable()->after('director');
            }

            // Asegurar que existan los campos de años
            $years = range(2020, 2026);
            foreach ($years as $y) {
                if (!Schema::hasColumn('clientes_estatales', 'anio_' . $y)) {
                    $table->string('anio_' . $y, 50)->nullable();
                }
            }

            // Agregar timestamps si no existen
            if (!Schema::hasColumn('clientes_estatales', 'created_at')) {
                $table->timestamp('created_at')->nullable()->useCurrent();
            }
            if (!Schema::hasColumn('clientes_estatales', 'updated_at')) {
                $table->timestamp('updated_at')->nullable()->useCurrentOnUpdate();
            }
        });
    }

    public function down()
    {
        if (!Schema::hasTable('clientes_estatales')) return;
        Schema::table('clientes_estatales', function (Blueprint $table) {
            $table->dropColumn([
                'no_cons',
                'resolucion_creacion',
                'resolucion_director',
            ]);
            // No elimina años ni timestamps para no perder datos
        });
    }
};