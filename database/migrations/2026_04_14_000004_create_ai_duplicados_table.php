<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_duplicados', function (Blueprint $table) {
            $table->id();
            $table->string('tabla', 64);
            $table->unsignedBigInteger('keep_id');
            $table->unsignedBigInteger('delete_id');
            $table->string('etiqueta', 255)->nullable();
            $table->text('motivo')->nullable();
            $table->json('datos')->nullable();
            $table->enum('estado', ['pendiente','fusionado','rechazado','error'])->default('pendiente');
            $table->string('revisado_por', 50)->nullable();
            $table->timestamps();
            $table->unique(['tabla','delete_id'], 'uniq_duplicado');
        });
    }
    public function down(): void { Schema::dropIfExists('ai_duplicados'); }
};
