<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ai_alertas', function (Blueprint $table) {
            $table->string('creado_por', 50)->nullable()->after('datos');
            $table->text('resolucion')->nullable()->after('creado_por');
            $table->string('resuelto_por', 50)->nullable()->after('resolucion');
            $table->timestamp('resuelto_en')->nullable()->after('resuelto_por');
        });
    }
    public function down(): void
    {
        Schema::table('ai_alertas', function (Blueprint $table) {
            $table->dropColumn(['creado_por', 'resolucion', 'resuelto_por', 'resuelto_en']);
        });
    }
};
