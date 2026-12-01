<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        $create = function (string $t, callable $fn) { if (!Schema::hasTable($t)) Schema::create($t, $fn); };

        $create('request_metrics', function (Blueprint $t) {
            $t->id();
            $t->string('metodo', 10);
            $t->string('ruta', 250);
            $t->smallInteger('status');
            $t->integer('ms');
            $t->string('usuario', 50)->nullable();
            $t->timestamps();
            $t->index('created_at', 'idx_metrics_fecha');
        });

        $create('observabilidad', function (Blueprint $t) {
            $t->id();
            $t->string('tipo', 60);
            $t->string('valor', 100);
            $t->text('detalles')->nullable();
            $t->timestamps();
            $t->index('tipo', 'idx_obs_tipo');
        });

        $create('backup_drills', function (Blueprint $t) {
            $t->id();
            $t->timestamp('fecha');
            $t->string('estado', 20);
            $t->text('detalles')->nullable();
            $t->timestamps();
        });

        $create('retenciones_log', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('documento_id')->nullable();
            $t->string('titulo', 200)->nullable();
            $t->string('usuario', 50)->nullable();
            $t->timestamp('eliminado_en')->nullable();
            $t->timestamps();
        });

        $create('offline_queue', function (Blueprint $t) {
            $t->id();
            $t->string('user_id', 50)->nullable();
            $t->string('url', 250);
            $t->string('metodo', 10)->default('POST');
            $t->text('payload')->nullable();
            $t->boolean('enviado')->default(false);
            $t->timestamps();
        });

        $create('field_permissions', function (Blueprint $t) {
            $t->id();
            $t->string('rol', 60);
            $t->string('campo', 80);
            $t->boolean('visible')->default(true);
            $t->timestamps();
            $t->unique(['rol', 'campo'], 'uniq_field_perm');
        });

        // Índices para las tablas grandes de operaciones.
        foreach ([
            'Proveedores para Salir al Mercado' => ['No Solicitud', 'Usuario', 'Tipo Producto', 'Proveedor', 'Momento'],
            'Solicitudes Proveedores' => ['No Solicitud', 'Id Proveedor'],
            'Contratos' => ['Id Proveedor', 'No Ctto'],
            'aduana_bills_of_lading' => ['numero', 'fecha_embarque', 'pais_origen'],
        ] as $tabla => $columnas) {
            if (!Schema::hasTable($tabla)) continue;
            foreach ($columnas as $col) {
                $nombre = 'idx_' . Str::snake(preg_replace('/[^A-Za-z0-9]/', '_', $tabla . '_' . $col));
                try {
                    DB::statement("CREATE INDEX `$nombre` ON `$tabla` (`$col`)");
                } catch (\Throwable $e) {
                    // El índice ya existe o la columna no es indexable.
                }
            }
        }
    }

    public function down(): void
    {
        foreach (['field_permissions','offline_queue','retenciones_log','backup_drills','observabilidad','request_metrics'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
