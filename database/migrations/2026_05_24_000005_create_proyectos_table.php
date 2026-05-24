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
        Schema::create('proyectos', function (Blueprint $table) {
            $table->id('IdProyecto');
            $table->string('Titulo', 150);
            $table->text('Descripcion');
            $table->string('ImagenURL', 255)->nullable();
            $table->string('Icono', 50)->nullable();
            $table->string('RolEnProyecto', 100)->nullable();
            $table->date('FechaCreacion')->nullable();
            $table->string('URL_EnVivo', 255)->nullable();
            $table->string('URL_GitHub', 255)->nullable();
            $table->unsignedBigInteger('IdCategoria')->nullable();
            $table->unsignedBigInteger('IdExperiencia')->nullable();

            $table->foreign('IdCategoria')->references('IdCategoria')->on('categorias')->onDelete('set null');
            $table->foreign('IdExperiencia')->references('IdExperiencia')->on('experiencias')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('proyectos');
    }
};
