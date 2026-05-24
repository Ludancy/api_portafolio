<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MensajeDeContacto extends Model
{
    protected $table = 'mensajes_de_contacto';
    protected $primaryKey = 'IdMensaje';
    public $timestamps = false;

    protected $fillable = [
        'NombreRemitente',
        'CorreoRemitente',
        'TextoMensaje',
    ];
}
