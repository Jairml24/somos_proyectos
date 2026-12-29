<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profesional', function (Blueprint $table) {
            $table->id();
            $table->string('tipo_documento', 3);
            $table->string('numero_documento', 12);
            $table->string('nombre', 200);
            $table->string('profesion', 60);
            $table->string('numero_colegiatura', 20)->nullable();
            $table->string('telefono', 9)->nullable();
            $table->string('email')->nullable();
            $table->boolean('activo')->default(true);
            $table->timestamps();

            $table->unique(['tipo_documento', 'numero_documento']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profesional');
    }
};