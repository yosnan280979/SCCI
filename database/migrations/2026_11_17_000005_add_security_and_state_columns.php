<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('Solicitudes')) return;
        Schema::table('Nomenclador Usuarios', function (Blueprint $table) {
            $table->timestamp('password_changed_at')->nullable();
            $table->unsignedSmallInteger('failed_login_attempts')->default(0);
            $table->timestamp('locked_until')->nullable();
        });

        Schema::table('Solicitudes', function (Blueprint $table) {
            $table->string('estado', 30)->default('borrador')->after('Usuario');
            $table->index('estado', 'idx_sol_estado');
        });

        DB::statement("UPDATE `Solicitudes` SET `estado` = 'cancelada' WHERE `Cancelada` = 1");
        DB::statement("UPDATE `Solicitudes` SET `estado` = 'contratada' WHERE `estado` = 'borrador' AND `Contratado real CUC` > 0");
        DB::statement("UPDATE `Solicitudes` SET `estado` = 'aprobada' WHERE `estado` = 'borrador' AND `Pendiente Contratar` = 1");
    }

    public function down(): void
    {
        if (!Schema::hasTable('Solicitudes')) return;
        Schema::table('Solicitudes', function (Blueprint $table) {
            $table->dropIndex('idx_sol_estado');
            $table->dropColumn('estado');
        });
        Schema::table('Nomenclador Usuarios', function (Blueprint $table) {
            $table->dropColumn(['password_changed_at', 'failed_login_attempts', 'locked_until']);
        });
    }
};
