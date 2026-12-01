<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('Contratos', function (Blueprint $table) {
            $table->string('firma_estado', 20)->default('pendiente');
            $table->timestamp('firma_fecha')->nullable();
            $table->string('firma_usuario', 50)->nullable();
        });
    }
    public function down(): void
    {
        Schema::table('Contratos', function (Blueprint $table) {
            $table->dropColumn(['firma_estado','firma_fecha','firma_usuario']);
        });
    }
};
