<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Experiencia extends Model
{
    protected $table = 'experiencias';
    protected $primaryKey = 'IdExperiencia';
    public $timestamps = false;

    protected $fillable = [
        'NombreEmpresa',
        'RolGeneral',
        'FechaInicio',
        'FechaFin',
        'Descripcion',
    ];

    protected $casts = [
        'FechaInicio' => 'date',
        'FechaFin' => 'date',
    ];

    public function proyectos()
    {
        return $this->hasMany(Proyecto::class, 'IdExperiencia', 'IdExperiencia');
    }

    public function tecnologias()
    {
        return $this->belongsToMany(Tecnologia::class, 'experiencia_tecnologia', 'IdExperiencia', 'IdTecnologia');
    }
}
