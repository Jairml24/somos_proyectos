<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Empresa extends Model
{
    protected $table = 'empresa';
    protected $appends = ['logo_url', 'representante_foto_url'];


    protected $fillable = [
        'ruc', 'razon_social', 'nombre_comercial', 'direccion', 'distrito', 'provincia',
        'departamento', 'telefono', 'email', 'web', 'representante_dni',
        'representante_nombre', 'representante_cargo', 'partida_registral',
    ];

    public function getLogoUrlAttribute(): ?string
    {
        return $this->logo ? asset('storage/'.$this->logo) : null;
    }

    public function getRepresentanteFotoUrlAttribute(): ?string
    {
        return $this->representante_foto ? asset('storage/'.$this->representante_foto) : null;
    }
}