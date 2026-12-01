<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class FixAutoIncrementSolicitudes extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('Solicitudes')) return;
        // Solo modificar la columna, NO agregar PRIMARY KEY porque ya existe
        DB::statement('ALTER TABLE `Solicitudes` MODIFY `Id Solicitud` INT NOT NULL AUTO_INCREMENT');
    }

    public function down()
    {
        if (!Schema::hasTable('Solicitudes')) return;
        DB::statement('ALTER TABLE `Solicitudes` MODIFY `Id Solicitud` INT NOT NULL');
    }
}