<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reunion', function (Blueprint $table) {
            $table->string('estado', 12)->default('programada');
            $table->string('motivo')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('reunion', fn (Blueprint $table) => $table->dropColumn(['estado', 'motivo']));
    }
};