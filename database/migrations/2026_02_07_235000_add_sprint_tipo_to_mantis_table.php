<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('mantis', function (Blueprint $table) {
            $table->string('sprint');
            $table->enum('tipo', ['mejora de funcionalidad', 'bug fix', 'actividad']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mantis', function (Blueprint $table) {
            $table->dropColumn(['sprint', 'tipo']);
        });
    }
};
