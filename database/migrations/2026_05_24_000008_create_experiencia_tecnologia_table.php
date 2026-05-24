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
        Schema::create('experiencia_tecnologia', function (Blueprint $table) {
            $table->unsignedBigInteger('IdExperiencia');
            $table->unsignedBigInteger('IdTecnologia');

            $table->primary(['IdExperiencia', 'IdTecnologia']);

            $table->foreign('IdExperiencia')->references('IdExperiencia')->on('experiencias')->onDelete('cascade');
            $table->foreign('IdTecnologia')->references('IdTecnologia')->on('tecnologias')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('experiencia_tecnologia');
    }
};
