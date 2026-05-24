<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Perfil extends Model
{
    protected $table = 'perfil';
    protected $primaryKey = 'IdPerfil';
    public $timestamps = false;

    protected $fillable = [
        'Nombre',
        'Titulo',
        'BadgeDisponibilidad',
        'Descripcion',
        'FotoRuta',
        'GithubURL',
        'LinkedinURL',
    ];
}
