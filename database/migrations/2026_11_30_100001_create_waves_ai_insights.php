<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('scci_ai_insights')) {
            Schema::create('scci_ai_insights', function (Blueprint $t) {
                $t->id();
                $t->string('tipo', 60);
                $t->string('titulo', 200);
                $t->text('texto');
                $t->unsignedBigInteger('referencia_id')->nullable();
                $t->string('idioma', 5)->default('es');
                $t->timestamps();
                $t->index('tipo', 'idx_scciai_tipo');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('scci_ai_insights');
    }
};
