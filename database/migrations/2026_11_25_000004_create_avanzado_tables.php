<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('user_2fa')) {
            Schema::create('user_2fa', function (Blueprint $table) {
                $table->string('user_id', 50)->primary();
                $table->string('secret', 64);
                $table->boolean('enabled')->default(false);
                $table->text('recovery_codes')->nullable();
                $table->timestamps();
            });
        }
        if (!Schema::hasTable('firma_digital')) {
            Schema::create('firma_digital', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('contrato_id');
                $table->string('usuario', 50)->nullable();
                $table->longText('firma_png');
                $table->string('ip', 45)->nullable();
                $table->string('hash', 64)->nullable();
                $table->timestamps();
                $table->index('contrato_id', 'idx_firma_contrato');
            });
        }
        if (!Schema::hasTable('conciliaciones')) {
            Schema::create('conciliaciones', function (Blueprint $table) {
                $table->id();
                $table->date('fecha');
                $table->string('cuenta', 120)->nullable();
                $table->decimal('saldo_banco', 15, 2)->default(0);
                $table->decimal('saldo_sistema', 15, 2)->default(0);
                $table->decimal('diferencia', 15, 2)->default(0);
                $table->enum('estado', ['pendiente', 'conciliado'])->default('pendiente');
                $table->text('notas')->nullable();
                $table->string('usuario', 50)->nullable();
                $table->timestamps();
            });
        }
        if (!Schema::hasTable('contrato_clausulas')) {
            Schema::create('contrato_clausulas', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('contrato_id');
                $table->string('titulo', 150);
                $table->text('contenido');
                $table->date('vigencia')->nullable();
                $table->string('usuario', 50)->nullable();
                $table->timestamps();
                $table->index('contrato_id', 'idx_clausula_contrato');
            });
        }
        if (Schema::hasTable('Nomenclador Paises') && !Schema::hasColumns('Nomenclador Paises', ['latitud', 'longitud'])) {
            Schema::table('Nomenclador Paises', function (Blueprint $table) {
                $table->decimal('latitud', 10, 6)->nullable()->after('País');
                $table->decimal('longitud', 10, 6)->nullable()->after('latitud');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('contrato_clausulas');
        Schema::dropIfExists('conciliaciones');
        Schema::dropIfExists('firma_digital');
        Schema::dropIfExists('user_2fa');
        if (Schema::hasTable('Nomenclador Paises') && Schema::hasColumns('Nomenclador Paises', ['latitud','longitud'])) {
            Schema::table('Nomenclador Paises', function (Blueprint $table) {
                $table->dropColumn(['latitud', 'longitud']);
            });
        }
    }
};
