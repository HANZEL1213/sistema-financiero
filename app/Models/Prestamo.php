<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Préstamo solicitado por un cliente en un banco (tabla `prestamos`).
 *
 * La base de datos calcula sola estas columnas, por eso NO están en $fillable
 * y nunca se escriben desde Laravel:
 *   codigo (P-0001), ganancia, total_rebajos, monto_entregado, etapa_desde
 * Después de crear un préstamo, usar $prestamo->refresh() para leerlas.
 */
class Prestamo extends Model
{
    protected $table = 'prestamos';

    const CREATED_AT = 'creado_en';
    const UPDATED_AT = 'actualizado_en';

    protected $fillable = [
        'cliente_id', 'banco_id', 'etapa_id', 'monto', 'porcentaje_ganancia',
        'fecha_desembolso', 'creado_por',
    ];

    protected function casts(): array
    {
        return [
            'monto'               => 'decimal:2',
            'porcentaje_ganancia' => 'decimal:2',
            'ganancia'            => 'decimal:2',
            'total_rebajos'       => 'decimal:2',
            'monto_entregado'     => 'decimal:2',
            'fecha_desembolso'    => 'date',
            'etapa_desde'         => 'datetime',
        ];
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function banco()
    {
        return $this->belongsTo(Banco::class, 'banco_id');
    }

    public function etapa()
    {
        return $this->belongsTo(EtapaPrestamo::class, 'etapa_id');
    }

    public function rebajos()
    {
        return $this->hasMany(PrestamoRebajo::class, 'prestamo_id');
    }

    public function historialEtapas()
    {
        return $this->hasMany(PrestamoHistorialEtapa::class, 'prestamo_id');
    }

    public function comisiones()
    {
        return $this->hasMany(Comision::class, 'prestamo_id');
    }
}
