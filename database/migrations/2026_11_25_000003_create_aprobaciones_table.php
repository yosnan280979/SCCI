<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('aprobaciones')) {
            Schema::create('aprobaciones', function (Blueprint $table) {
                $table->id();
                $table->string('modulo', 60);
                $table->unsignedBigInteger('referencia_id')->nullable();
                $table->string('titulo', 200);
                $table->text('descripcion')->nullable();
                $table->string('solicitado_por', 50)->nullable();
                $table->string('aprobador', 50)->nullable();
                $table->enum('estado', ['pendiente', 'aprobado', 'rechazado'])->default('pendiente');
                $table->text('notas')->nullable();
                $table->string('resuelto_por', 50)->nullable();
                $table->timestamp('resuelto_en')->nullable();
                $table->timestamps();
                $table->index(['estado', 'modulo'], 'idx_aprobaciones_estado');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('aprobaciones');
    }
};
