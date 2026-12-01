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
            if (!Schema::hasColumn('clientes_estatales', 'resolucion_director')) {
                $table->string('resolucion_director')->nullable()->after('director');
            }
        });
    }

    public function down()
    {
        if (!Schema::hasTable('clientes_estatales')) return;
        Schema::table('clientes_estatales', function (Blueprint $table) {
            if (Schema::hasColumn('clientes_estatales', 'resolucion_director')) {
                $table->dropColumn('resolucion_director');
            }
        });
    }
};