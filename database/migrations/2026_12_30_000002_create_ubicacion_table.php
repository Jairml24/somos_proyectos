<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ubicacion', function (Blueprint $table) {
            $table->id();
            $table->string('region', 60);
            $table->string('provincia', 80);
            $table->string('distrito', 80);
            $table->boolean('activo')->default(true);
            $table->timestamps();

            $table->unique(['region', 'provincia', 'distrito']);
        });

        Schema::table('reunion', function (Blueprint $table) {
            $table->foreignId('ubicacion_id')->nullable()->after('hora_fin')
                ->constrained('ubicacion')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('reunion', fn(Blueprint $table) => $table->dropConstrainedForeignId('ubicacion_id'));
        Schema::dropIfExists('ubicacion');
    }
};