<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterSolicitudesNoSolicitudNullable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('Solicitudes')) return;
        Schema::table('Solicitudes', function (Blueprint $table) {
            $table->string('No Solicitud')->nullable()->change();
        });
    }

    public function down()
    {
        if (!Schema::hasTable('Solicitudes')) return;
        Schema::table('Solicitudes', function (Blueprint $table) {
            $table->string('No Solicitud')->nullable(false)->change();
        });
    }
}