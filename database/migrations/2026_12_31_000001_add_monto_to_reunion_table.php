<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reunion', function (Blueprint $table) {
            $table->decimal('monto', 10, 2)->nullable()->after('cobrado');
        });
    }

    public function down(): void
    {
        Schema::table('reunion', fn (Blueprint $table) => $table->dropColumn('monto'));
    }
};