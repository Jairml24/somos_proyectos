<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('forma_pago_cuota', function (Blueprint $table) {
            $table->id();
            $table->foreignId('forma_pago_id')->constrained('forma_pago')->cascadeOnDelete();
            $table->unsignedTinyInteger('numero');
            $table->decimal('porcentaje', 5, 2);
            $table->timestamps();

            $table->unique(['forma_pago_id', 'numero']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('forma_pago_cuota');
    }
};