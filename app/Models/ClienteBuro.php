<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Datos del buró de crédito del cliente, uno por cliente (tabla `cliente_buro`). */
class ClienteBuro extends Model
{
    protected $table = 'cliente_buro';
    protected $primaryKey = 'cliente_id';
    public $incrementing = false;

    const CREATED_AT = null;
    const UPDATED_AT = 'actualizado_en';

    protected $fillable = [
        'puntaje', 'referencias_positivas', 'referencias_negativas',
        'cantidad_juicios', 'entidades_con_deuda', 'registrado_por',
    ];

    protected function casts(): array
    {
        return ['puntaje' => 'decimal:2'];
    }

    /** Las entidades se guardan como texto separado por comas; esto las devuelve como lista. */
    public function entidades(): array
    {
        return array_values(array_filter(array_map('trim', explode(',', (string) $this->entidades_con_deuda))));
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }
}
