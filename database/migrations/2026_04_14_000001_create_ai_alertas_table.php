<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_alertas', function (Blueprint $table) {
            $table->id();
            $table->string('tipo', 60);
            $table->enum('severidad', ['alta', 'media', 'baja'])->default('media');
            $table->string('modulo', 60)->default('general');
            $table->unsignedBigInteger('referencia_id')->nullable();
            $table->string('titulo', 200);
            $table->text('mensaje');
            $table->json('datos')->nullable();
            $table->boolean('leida')->default(false);
            $table->timestamps();
            $table->index(['tipo', 'referencia_id']);
            $table->index('leida');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_alertas');
    }
};
