<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('scci_predictive_alerts')) {
            Schema::table('scci_predictive_alerts', function (Blueprint $table) {
                if (!Schema::hasColumn('scci_predictive_alerts', 'resuelto_en')) $table->timestamp('resuelto_en')->nullable()->after('estado');
                if (!Schema::hasColumn('scci_predictive_alerts', 'resuelto_por')) $table->string('resuelto_por', 100)->nullable()->after('resuelto_en');
                if (!Schema::hasColumn('scci_predictive_alerts', 'notas')) $table->text('notas')->nullable()->after('resuelto_por');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('scci_predictive_alerts')) {
            Schema::table('scci_predictive_alerts', function (Blueprint $table) {
                $cols = ['notas','resuelto_por','resuelto_en'];
                foreach ($cols as $c) { if (Schema::hasColumn('scci_predictive_alerts', $c)) $table->dropColumn($c); }
            });
        }
    }
};
