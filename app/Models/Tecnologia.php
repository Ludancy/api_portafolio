<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tecnologia extends Model
{
    protected $table = 'tecnologias';
    protected $primaryKey = 'IdTecnologia';
    public $timestamps = false;

    protected $fillable = [
        'Nombre',
        'ClaseIcono',
        'Categoria',
    ];

    public function proyectos()
    {
        return $this->belongsToMany(Proyecto::class, 'proyecto_tecnologia', 'IdTecnologia', 'IdProyecto');
    }

    public function experiencias()
    {
        return $this->belongsToMany(Experiencia::class, 'experiencia_tecnologia', 'IdTecnologia', 'IdExperiencia');
    }
}
