<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('clientes_estatales')) return;
        Schema::table('clientes_estatales', function (Blueprint $table) {
            // Cambiar id a autoincremental y clave primaria (si no lo es)
            // Primero lo convertimos a unsigned integer
            $table->unsignedInteger('id')->autoIncrement()->primary()->change();
            
            // Corregir ministerio a string
            $table->string('ministerio')->nullable()->change();
        });
    }

    public function down()
    {
        if (!Schema::hasTable('clientes_estatales')) return;
        Schema::table('clientes_estatales', function (Blueprint $table) {
            $table->integer('id')->nullable(false)->change();
            $table->integer('ministerio')->nullable()->change();
        });
    }
};