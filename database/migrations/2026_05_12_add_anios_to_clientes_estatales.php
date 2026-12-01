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
            for ($year = 2020; $year <= 2026; $year++) {
                $column = 'anio_' . $year;
                if (!Schema::hasColumn('clientes_estatales', $column)) {
                    $table->string($column, 50)->nullable();
                }
            }
        });
    }

    public function down()
    {
        if (!Schema::hasTable('clientes_estatales')) return;
        Schema::table('clientes_estatales', function (Blueprint $table) {
            for ($year = 2020; $year <= 2026; $year++) {
                $table->dropColumn('anio_' . $year);
            }
        });
    }
};