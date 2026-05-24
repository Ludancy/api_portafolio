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
        Schema::create('perfil', function (Blueprint $table) {
            $table->id('IdPerfil');
            $table->string('Nombre', 100);
            $table->string('Titulo', 150);
            $table->string('BadgeDisponibilidad', 100)->nullable();
            $table->text('Descripcion');
            $table->string('FotoRuta', 255)->nullable();
            $table->string('GithubURL', 255)->nullable();
            $table->string('LinkedinURL', 255)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perfil');
    }
};
