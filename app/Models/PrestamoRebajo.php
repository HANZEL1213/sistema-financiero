<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Deuda del cliente que el asesor paga antes del desembolso (tabla `prestamo_rebajos`).
 * Al guardar, borrar o editar uno, la base recalcula sola `prestamos.total_rebajos`.
 */
class PrestamoRebajo extends Model
{
    protected $table = 'prestamo_rebajos';

    const CREATED_AT = 'creado_en';
    const UPDATED_AT = null;

    protected $fillable = ['prestamo_id', 'concepto', 'descripcion', 'monto', 'fecha', 'creado_por'];

    protected function casts(): array
    {
        return ['monto' => 'decimal:2', 'fecha' => 'date'];
    }

    public function prestamo()
    {
        return $this->belongsTo(Prestamo::class, 'prestamo_id');
    }
}
