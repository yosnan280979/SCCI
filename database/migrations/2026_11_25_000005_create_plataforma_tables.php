<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $create = function (string $name, callable $fn) {
            if (!Schema::hasTable($name)) Schema::create($name, $fn);
        };

        $create('user_columns', function (Blueprint $t) {
            $t->id();
            $t->string('user_id', 50);
            $t->string('ruta', 200);
            $t->text('columnas');
            $t->timestamps();
            $t->unique(['user_id', 'ruta'], 'uniq_user_columns');
        });

        $create('password_history', function (Blueprint $t) {
            $t->id();
            $t->string('user_id', 50);
            $t->string('PWD', 255);
            $t->timestamps();
            $t->index('user_id', 'idx_pwd_history_user');
        });

        $create('scci_settings', function (Blueprint $t) {
            $t->string('clave', 80)->primary();
            $t->text('valor')->nullable();
            $t->timestamps();
        });

        $create('webhooks_out', function (Blueprint $t) {
            $t->id();
            $t->string('nombre', 100);
            $t->string('url', 500);
            $t->string('evento', 80);
            $t->string('secret', 120);
            $t->boolean('activo')->default(true);
            $t->timestamps();
        });

        $create('webhook_deliveries', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('webhook_id')->nullable();
            $t->string('evento', 80)->nullable();
            $t->text('payload')->nullable();
            $t->string('estado', 20)->default('pendiente');
            $t->integer('intentos')->default(0);
            $t->text('respuesta')->nullable();
            $t->timestamps();
            $t->index('estado', 'idx_webhook_deliv_estado');
        });

        $create('expediente_estados', function (Blueprint $t) {
            $t->id();
            $t->string('modulo', 60);
            $t->unsignedBigInteger('referencia_id');
            $t->string('estado', 60);
            $t->text('notas')->nullable();
            $t->string('usuario', 50)->nullable();
            $t->timestamps();
            $t->index(['modulo', 'referencia_id'], 'idx_expediente_estado');
        });

        $create('push_subscriptions', function (Blueprint $t) {
            $t->id();
            $t->string('user_id', 50);
            $t->text('endpoint');
            $t->text('p256dh');
            $t->text('auth');
            $t->string('dispositivo', 150)->nullable();
            $t->timestamps();
            $t->index('user_id', 'idx_push_user');
        });

        $create('bi_resumen_mensual', function (Blueprint $t) {
            $t->id();
            $t->smallInteger('anio');
            $t->tinyInteger('mes');
            $t->string('modulo', 60);
            $t->integer('cantidad')->default(0);
            $t->decimal('valor', 18, 2)->default(0);
            $t->timestamps();
            $t->unique(['anio', 'mes', 'modulo'], 'uniq_bi_mensual');
        });

        $create('gestor_carpetas', function (Blueprint $t) {
            $t->id();
            $t->string('nombre', 150);
            $t->unsignedBigInteger('padre_id')->nullable();
            $t->integer('retencion_dias')->nullable();
            $t->timestamps();
        });

        $create('gestor_documentos', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('carpeta_id')->nullable();
            $t->string('titulo', 200);
            $t->text('contenido')->nullable();
            $t->string('archivo', 255)->nullable();
            $t->integer('version_actual')->default(1);
            $t->date('retencion_hasta')->nullable();
            $t->string('usuario', 50)->nullable();
            $t->timestamps();
        });

        $create('ocr_resultados', function (Blueprint $t) {
            $t->id();
            $t->string('user_id', 50)->nullable();
            $t->string('archivo', 255)->nullable();
            $t->text('resultado')->nullable();
            $t->string('estado', 20)->default('pendiente');
            $t->timestamps();
        });

        $create('gestor_versiones', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('documento_id');
            $t->integer('version');
            $t->string('archivo', 255)->nullable();
            $t->text('contenido')->nullable();
            $t->string('usuario', 50)->nullable();
            $t->text('notas')->nullable();
            $t->timestamps();
            $t->index('documento_id', 'idx_gestor_versiones_doc');
        });
    }

    public function down(): void
    {
        foreach (['ocr_resultados','gestor_versiones','gestor_documentos','gestor_carpetas','bi_resumen_mensual',
                  'push_subscriptions','expediente_estados','webhook_deliveries','webhooks_out',
                  'scci_settings','password_history','user_columns'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
