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
        Schema::create('mensajes_de_contacto', function (Blueprint $table) {
            $table->id('IdMensaje');
            $table->string('NombreRemitente', 150);
            $table->string('CorreoRemitente', 150);
            $table->text('TextoMensaje');
            $table->timestamp('MarcaDeTiempoEnvio')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mensajes_de_contacto');
    }
};
