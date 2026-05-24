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
        Schema::create('proyecto_tecnologia', function (Blueprint $table) {
            $table->unsignedBigInteger('IdProyecto');
            $table->unsignedBigInteger('IdTecnologia');

            $table->primary(['IdProyecto', 'IdTecnologia']);

            $table->foreign('IdProyecto')->references('IdProyecto')->on('proyectos')->onDelete('cascade');
            $table->foreign('IdTecnologia')->references('IdTecnologia')->on('tecnologias')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('proyecto_tecnologia');
    }
};
