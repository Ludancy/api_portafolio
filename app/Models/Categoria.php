<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    protected $table = 'categorias';
    protected $primaryKey = 'IdCategoria';
    public $timestamps = false;

    protected $fillable = [
        'NombreCategoria',
    ];

    public function proyectos()
    {
        return $this->hasMany(Proyecto::class, 'IdCategoria', 'IdCategoria');
    }
}
