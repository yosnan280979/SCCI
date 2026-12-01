<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUsuarioToSolicitudesTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('Solicitudes')) return;
        Schema::table('Solicitudes', function (Blueprint $table) {
            $table->string('Usuario')->nullable()->after('Id Centro Balance');
        });
    }

    public function down()
    {
        if (!Schema::hasTable('Solicitudes')) return;
        Schema::table('Solicitudes', function (Blueprint $table) {
            $table->dropColumn('Usuario');
        });
    }
}