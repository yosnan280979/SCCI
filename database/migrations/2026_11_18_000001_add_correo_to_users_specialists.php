<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('Nomenclador Especialistas')) return;
        Schema::table('Nomenclador Usuarios', function (Blueprint $table) {
            $table->string('Correo', 255)->nullable()->after('Nombre completo');
        });
        Schema::table('Nomenclador Especialistas', function (Blueprint $table) {
            $table->string('Correo', 255)->nullable()->after('Especialista');
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('Nomenclador Especialistas')) return;
        Schema::table('Nomenclador Usuarios', function (Blueprint $table) {
            $table->dropColumn('Correo');
        });
        Schema::table('Nomenclador Especialistas', function (Blueprint $table) {
            $table->dropColumn('Correo');
        });
    }
};
