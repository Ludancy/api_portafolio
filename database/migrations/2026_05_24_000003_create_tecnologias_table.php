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
        Schema::create('tecnologias', function (Blueprint $table) {
            $table->id('IdTecnologia');
            $table->string('Nombre', 100)->unique();
            $table->string('ClaseIcono', 100)->nullable();
            $table->enum('Categoria', ['Backend', 'Frontend', 'Databases', 'Especialidades', 'Otros']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tecnologias');
    }
};
