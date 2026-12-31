<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('reunion', function (Blueprint $table) {
            $table->string('modalidad', 10)->default('estudio')->after('hora_fin');
            $table->boolean('cobrado')->nullable()->after('modalidad');
        });
    }

    public function down(): void
    {
        Schema::table('reunion', fn(Blueprint $table) => $table->dropColumn(['modalidad', 'cobrado']));
    }
};