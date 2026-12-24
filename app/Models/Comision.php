<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Comisión de un beneficiario sobre un préstamo (tabla `comisiones`).
 * No se pueden borrar (la base lo impide). El monto debe ser monto_base * porcentaje / 100,
 * redondeado a 2 decimales (la base lo verifica).
 * Quien cobra es UNO de: usuario, cliente o persona externa.
 */
class Comision extends Model
{
    protected $table = 'comisiones';

    const CREATED_AT = 'fecha_creacion';
    const UPDATED_AT = 'actualizado_en';

    protected $fillable = [
        'prestamo_id', 'cliente_id', 'tipo',
        'beneficiario_usuario_id', 'beneficiario_cliente_id', 'beneficiario_externo_id',
        'monto_base', 'porcentaje', 'monto', 'estado_id', 'fecha_pago', 'creado_por',
    ];

    protected function casts(): array
    {
        return [
            'monto_base' => 'decimal:2',
            'porcentaje' => 'decimal:2',
            'monto'      => 'decimal:2',
            'fecha_pago' => 'date',
        ];
    }

    /** Quién cobra: el usuario, el cliente o la persona externa (el que no sea nulo). */
    public function getBeneficiarioAttribute()
    {
        return $this->beneficiarioUsuario ?? $this->beneficiarioCliente ?? $this->beneficiarioExterno;
    }

    public function prestamo()
    {
        return $this->belongsTo(Prestamo::class, 'prestamo_id');
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function estado()
    {
        return $this->belongsTo(EstadoComision::class, 'estado_id');
    }

    public function beneficiarioUsuario()
    {
        return $this->belongsTo(Usuario::class, 'beneficiario_usuario_id');
    }

    public function beneficiarioCliente()
    {
        return $this->belongsTo(Cliente::class, 'beneficiario_cliente_id');
    }

    public function beneficiarioExterno()
    {
        return $this->belongsTo(ReferidorExterno::class, 'beneficiario_externo_id');
    }
}
