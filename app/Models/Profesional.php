<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profesional extends Model
{
    /** Opciones del desplegable: agrega o quita aquí. */
    public const PROFESIONES = [
        'Arquitecto',
        'Ingeniero civil',
        'Ingeniero eléctrico',
        'Ingeniero sanitario',
        'Diseñador de interiores',
        'Topógrafo',
        'Dibujante técnico',
        'Otro',
    ];

    protected $table = 'profesional';

    protected $fillable = [
        'tipo_documento',
        'numero_documento',
        'nombre',
        'profesion',
        'numero_colegiatura',
        'telefono',
        'email',
        'activo',
    ];

    protected function casts(): array
    {
        return ['activo' => 'boolean'];
    }
}