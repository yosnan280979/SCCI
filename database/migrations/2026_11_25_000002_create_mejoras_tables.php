<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('user_filters')) {
            Schema::create('user_filters', function (Blueprint $table) {
                $table->id();
                $table->string('user_id', 50);
                $table->string('ruta', 200);
                $table->string('nombre', 120);
                $table->text('query_string')->nullable();
                $table->timestamps();
                $table->unique(['user_id', 'ruta', 'nombre'], 'uniq_user_filter');
            });
        }
        if (!Schema::hasTable('user_notification_prefs')) {
            Schema::create('user_notification_prefs', function (Blueprint $table) {
                $table->id();
                $table->string('user_id', 50);
                $table->string('evento', 60);
                $table->boolean('inapp')->default(true);
                $table->boolean('email')->default(true);
                $table->timestamps();
                $table->unique(['user_id', 'evento'], 'uniq_user_notif_pref');
            });
        }
        if (!Schema::hasTable('registro_notas')) {
            Schema::create('registro_notas', function (Blueprint $table) {
                $table->id();
                $table->string('tabla', 100);
                $table->unsignedBigInteger('registro_id');
                $table->string('usuario', 50)->nullable();
                $table->text('nota');
                $table->string('archivo', 255)->nullable();
                $table->timestamps();
                $table->index(['tabla', 'registro_id'], 'idx_notas_registro');
            });
        }
        if (!Schema::hasTable('registro_historial')) {
            Schema::create('registro_historial', function (Blueprint $table) {
                $table->id();
                $table->string('tabla', 100);
                $table->unsignedBigInteger('registro_id');
                $table->string('usuario', 50)->nullable();
                $table->string('accion', 40);
                $table->text('antes')->nullable();
                $table->text('despues')->nullable();
                $table->timestamps();
                $table->index(['tabla', 'registro_id'], 'idx_historial_registro');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('registro_historial');
        Schema::dropIfExists('registro_notas');
        Schema::dropIfExists('user_notification_prefs');
        Schema::dropIfExists('user_filters');
    }
};
