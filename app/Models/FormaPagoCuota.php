<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormaPagoCuota extends Model
{
    protected $table = 'forma_pago_cuota';

    protected $fillable = ['forma_pago_id', 'numero', 'porcentaje'];

    protected function casts(): array
    {
        return ['porcentaje' => 'decimal:2'];
    }
}