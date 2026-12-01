<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('clientes_fgne')) return;
        if (!Schema::hasColumn('clientes_fgne', 'created_at')) {
            Schema::table('clientes_fgne', function (Blueprint $table) {
                $table->timestamp('created_at')->nullable()->useCurrent();
            });
        }
        if (!Schema::hasColumn('clientes_fgne', 'updated_at')) {
            Schema::table('clientes_fgne', function (Blueprint $table) {
                $table->timestamp('updated_at')->nullable()->useCurrentOnUpdate();
            });
        }
    }

    public function down()
    {
        if (!Schema::hasTable('clientes_fgne')) return;
        Schema::table('clientes_fgne', function (Blueprint $table) {
            $table->dropColumn(['created_at', 'updated_at']);
        });
    }
};