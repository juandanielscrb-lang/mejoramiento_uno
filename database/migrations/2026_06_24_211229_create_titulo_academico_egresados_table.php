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
        Schema::create('titulo_academico_egresados', function (Blueprint $table) {
            $table->id();
            $table->foreignId('titulo_academico_id')
            ->constrained('titulo_academicos');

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
        Schema::dropIfExists('titulo_academico_egresados');
    }
};
