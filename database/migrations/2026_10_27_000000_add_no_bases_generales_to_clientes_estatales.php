<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('clientes_estatales')) return;
        Schema::table('clientes_estatales', function (Blueprint $table) {
            $table->string('no_bases_generales')->nullable()->after('no_cons');
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('clientes_estatales')) return;
        Schema::table('clientes_estatales', function (Blueprint $table) {
            $table->dropColumn('no_bases_generales');
        });
    }
};