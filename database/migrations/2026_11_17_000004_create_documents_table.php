<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('ruta');
            $table->string('mime', 100)->nullable();
            $table->unsignedBigInteger('size')->default(0);
            $table->string('modulo', 60)->nullable();
            $table->nullableMorphs('documentable');
            $table->string('uploaded_by')->nullable();
            $table->timestamps();
            $table->index('modulo');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
