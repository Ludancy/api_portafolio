<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proyecto extends Model
{
    protected $table = 'proyectos';
    protected $primaryKey = 'IdProyecto';
    public $timestamps = false;

    protected $fillable = [
        'Titulo',
        'Descripcion',
        'ImagenURL',
        'Icono',
        'RolEnProyecto',
        'FechaCreacion',
        'URL_EnVivo',
        'URL_GitHub',
        'IdCategoria',
        'IdExperiencia',
    ];

    protected $casts = [
        'FechaCreacion' => 'date',
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'IdCategoria', 'IdCategoria');
    }

    public function experiencia()
    {
        return $this->belongsTo(Experiencia::class, 'IdExperiencia', 'IdExperiencia');
    }

    public function tecnologias()
    {
        return $this->belongsToMany(Tecnologia::class, 'proyecto_tecnologia', 'IdProyecto', 'IdTecnologia');
    }
}
