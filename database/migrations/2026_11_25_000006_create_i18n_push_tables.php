<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('traducciones')) {
            Schema::create('traducciones', function (Blueprint $t) {
                $t->id();
                $t->string('hash', 32)->unique();
                $t->text('texto_es');
                $t->text('texto_en')->nullable();
                $t->timestamps();
            });
        }
        if (Schema::hasTable('notifications') && !Schema::hasColumn('notifications', 'push_enviado')) {
            Schema::table('notifications', function (Blueprint $t) {
                $t->boolean('push_enviado')->default(false)->after('read_at');
            });
        }
        foreach (['scci_settings', 'traducciones'] as $tabla) {
            // Nothing else: settings table already exists from previous migration.
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('traducciones');
        if (Schema::hasColumn('notifications', 'push_enviado')) {
            Schema::table('notifications', function (Blueprint $t) { $t->dropColumn('push_enviado'); });
        }
    }
};
