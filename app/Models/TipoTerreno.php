<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoTerreno extends Model
{
    protected $table = 'tipo_terreno';

    protected $fillable = ['nombre', 'descripcion', 'activo'];

    protected function casts(): array
    {
        return ['activo' => 'boolean'];
    }
}