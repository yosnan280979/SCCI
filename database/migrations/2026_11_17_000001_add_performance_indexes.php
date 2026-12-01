<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('Proveedores para Salir al Mercado')) {
        Schema::table('Proveedores para Salir al Mercado', function (Blueprint $table) {
            $table->index('Momento', 'idx_psm_momento');
            $table->index('Usuario', 'idx_psm_usuario');
            $table->index('No Solicitud', 'idx_psm_solicitud');
            $table->index('Proveedor', 'idx_psm_proveedor');
        });
        }

        if (Schema::hasTable('Solicitudes Proveedores')) {
        Schema::table('Solicitudes Proveedores', function (Blueprint $table) {
            $table->index('Id Solicitud', 'idx_sp_solicitud');
            $table->index('Id Proveedor', 'idx_sp_proveedor');
            $table->index('Fecha Oferta', 'idx_sp_fecha_oferta');
        });
        }

        if (Schema::hasTable('Solicitudes')) {
        Schema::table('Solicitudes', function (Blueprint $table) {
            $table->index('Fecha Solicitud', 'idx_sol_fecha');
            $table->index('Usuario', 'idx_sol_usuario');
            $table->index('No Solicitud', 'idx_sol_numero');
        });
        }

        if (Schema::hasTable('Control de Usuarios')) {
        Schema::table('Control de Usuarios', function (Blueprint $table) {
            $table->index('Entrada', 'idx_cu_entrada');
        });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('Proveedores para Salir al Mercado')) {
        Schema::table('Proveedores para Salir al Mercado', function (Blueprint $table) {
            $table->dropIndex('idx_psm_momento');
            $table->dropIndex('idx_psm_usuario');
            $table->dropIndex('idx_psm_solicitud');
            $table->dropIndex('idx_psm_proveedor');
        });
        }
        if (Schema::hasTable('Solicitudes Proveedores')) {
        Schema::table('Solicitudes Proveedores', function (Blueprint $table) {
            $table->dropIndex('idx_sp_solicitud');
            $table->dropIndex('idx_sp_proveedor');
            $table->dropIndex('idx_sp_fecha_oferta');
        });
        }
        if (Schema::hasTable('Solicitudes')) {
        Schema::table('Solicitudes', function (Blueprint $table) {
            $table->dropIndex('idx_sol_fecha');
            $table->dropIndex('idx_sol_usuario');
            $table->dropIndex('idx_sol_numero');
        });
        }
        if (Schema::hasTable('Control de Usuarios')) {
        Schema::table('Control de Usuarios', function (Blueprint $table) {
            $table->dropIndex('idx_cu_entrada');
        });
        }
    }
};
