<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('Solicitudes')) return;
        Schema::table('Solicitudes', function (Blueprint $table) {
            // Cambiar la longitud de 'No correo' a 20 caracteres (o la que necesites)
            $table->string('No correo', 20)->nullable()->change();
            
            // Opcional: también puedes ajustar otros campos si lo ves necesario
            // $table->string('Decripción Solicitud', 500)->nullable()->change();
            // $table->text('Observaciones')->nullable()->change(); // si es TEXT no hace falta
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('Solicitudes')) return;
        Schema::table('Solicitudes', function (Blueprint $table) {
            // Revertir a la longitud anterior (ej. 4)
            $table->string('No correo', 4)->nullable()->change();
        });
    }
};