<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_menu_permissions', function (Blueprint $table) {
            $table->id();
            $table->string('usuario', 50);
            $table->string('menu_key', 120);
            $table->boolean('allowed')->default(true);
            $table->timestamps();
            $table->unique(['usuario', 'menu_key']);
            $table->index('usuario');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_menu_permissions');
    }
};
