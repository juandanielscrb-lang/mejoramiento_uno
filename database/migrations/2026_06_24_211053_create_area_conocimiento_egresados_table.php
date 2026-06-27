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
        Schema::create('area_conocimiento_egresados', function (Blueprint $table) {
            $table->id();
            $table->foreignId('area_conocimiento_id')
            ->constrained('area_conocimientos');

            $table->foreignId('egresado_id')
            ->constrained('egresados');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('area_conocimiento_egresados');
    }
};
