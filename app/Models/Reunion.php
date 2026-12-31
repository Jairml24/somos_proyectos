<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reunion extends Model
{
    protected $table = 'reunion';

    protected $fillable = [
        'cliente_id',
        'titulo',
        'fecha',
        'hora_inicio',
        'hora_fin',
        'modalidad',
        'cobrado',
        'ubicacion_id',
        'lugar',
        'apuntes',
    ];

    protected function casts(): array
    {
        return ['cobrado' => 'boolean'];
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    public function ubicacion(): BelongsTo
    {
        return $this->belongsTo(Ubicacion::class);
    }
}