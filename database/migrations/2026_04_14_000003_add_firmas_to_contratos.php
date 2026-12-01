<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('Contratos')) return;
        Schema::table('Contratos', function (Blueprint $table) {
            if (!Schema::hasColumn('Contratos', 'firma_estado')) $table->string('firma_estado', 20)->default('pendiente');
            if (!Schema::hasColumn('Contratos', 'firma_fecha')) $table->timestamp('firma_fecha')->nullable();
            if (!Schema::hasColumn('Contratos', 'firma_usuario')) $table->string('firma_usuario', 50)->nullable();
        });
    }
    public function down(): void
    {
        if (!Schema::hasTable('Contratos')) return;
        Schema::table('Contratos', function (Blueprint $table) {
            $cols = array_filter(['firma_estado','firma_fecha','firma_usuario'], fn($c) => Schema::hasColumn('Contratos', $c));
            if ($cols) $table->dropColumn(array_values($cols));
        });
    }
};
