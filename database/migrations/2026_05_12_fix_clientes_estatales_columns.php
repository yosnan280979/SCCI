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
            // Eliminar columnas problemáticas si existen
            $columnsToDrop = ['nombre_director', 'codigo_nit', 'resolucion_director', 'convenios_firmados', 'anno_2020', 'anno_2021', 'anno_2022', 'anno_2023', 'anno_2024', 'anno_2025', 'anno_2026', 'anio_2020', 'anio_2021', 'anio_2022', 'anio_2023', 'anio_2024', 'anio_2025', 'anio_2026'];
            foreach ($columnsToDrop as $col) {
                if (Schema::hasColumn('clientes_estatales', $col)) {
                    $table->dropColumn($col);
                }
            }

            // Agregar columnas correctas con tipos adecuados
            if (!Schema::hasColumn('clientes_estatales', 'no_cons')) {
                $table->integer('no_cons')->nullable()->after('id');
            }
            if (!Schema::hasColumn('clientes_estatales', 'ministerio')) {
                $table->string('ministerio')->nullable();
            }
            if (!Schema::hasColumn('clientes_estatales', 'nombre_empresa')) {
                $table->string('nombre_empresa');
            } else {
                // Si existe pero es integer, la cambiamos a string
                $table->string('nombre_empresa')->nullable(false)->change();
            }
            if (!Schema::hasColumn('clientes_estatales', 'codigo_reeup')) {
                $table->string('codigo_reeup')->nullable();
            }
            if (!Schema::hasColumn('clientes_estatales', 'resolucion_creacion')) {
                $table->string('resolucion_creacion')->nullable();
            }
            if (!Schema::hasColumn('clientes_estatales', 'direccion')) {
                $table->text('direccion')->nullable();
            }
            if (!Schema::hasColumn('clientes_estatales', 'telefono')) {
                $table->string('telefono')->nullable();
            }
            if (!Schema::hasColumn('clientes_estatales', 'director')) {
                $table->string('director')->nullable();
            }
            if (!Schema::hasColumn('clientes_estatales', 'resolucion_director')) {
                $table->string('resolucion_director')->nullable();
            }
            if (!Schema::hasColumn('clientes_estatales', 'email')) {
                $table->string('email')->nullable();
            }
            if (!Schema::hasColumn('clientes_estatales', 'cuentas_bancarias')) {
                $table->text('cuentas_bancarias')->nullable();
            }
            if (!Schema::hasColumn('clientes_estatales', 'convenios')) {
                $table->text('convenios')->nullable();
            }
            // Años
            for ($y = 2020; $y <= 2026; $y++) {
                $col = 'anio_'.$y;
                if (!Schema::hasColumn('clientes_estatales', $col)) {
                    $table->string($col, 50)->nullable();
                }
            }
            // Timestamps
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
        // Opcional
    }
};