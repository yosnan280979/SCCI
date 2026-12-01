<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPolymorphicClientsToSolicitudes extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('Solicitudes')) return;
        Schema::table('Solicitudes', function (Blueprint $table) {
            // Hacer nullable la FK actual
            $table->integer('Id Cliente')->nullable()->change();

            // Nuevos campos para cliente polimórfico
            $table->string('tipo_cliente')->nullable()->after('Id Cliente');
            $table->unsignedBigInteger('id_cliente_referencia')->nullable()->after('tipo_cliente');
        });
    }

    public function down()
    {
        if (!Schema::hasTable('Solicitudes')) return;
        Schema::table('Solicitudes', function (Blueprint $table) {
            $table->integer('Id Cliente')->nullable(false)->change();
            $table->dropColumn(['tipo_cliente', 'id_cliente_referencia']);
        });
    }
}