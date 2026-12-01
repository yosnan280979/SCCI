<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_sugerencias', function (Blueprint $table) {
            $table->id();
            $table->string('tipo', 60);
            $table->string('tabla', 64);
            $table->unsignedBigInteger('registro_id');
            $table->string('campo', 64);
            $table->text('valor_actual')->nullable();
            $table->text('valor_propuesto');
            $table->unsignedTinyInteger('confianza')->default(80);
            $table->text('motivo');
            $table->enum('estado', ['pendiente', 'aplicada', 'rechazada'])->default('pendiente');
            $table->timestamp('aplicada_at')->nullable();
            $table->string('aplicada_por', 50)->nullable();
            $table->timestamps();
            $table->unique(['tipo', 'tabla', 'registro_id', 'campo'], 'uniq_sugerencia');
            $table->index('estado');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_sugerencias');
    }
};
