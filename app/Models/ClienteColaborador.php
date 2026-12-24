<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Socio o ejecutivo asignado a un cliente (tabla `cliente_colaboradores`).
 * Mientras `activo` sea true, esa persona ve al cliente. Para quitárselo se pone
 * activo = false (no se borra, así queda el historial).
 */
class ClienteColaborador extends Model
{
    protected $table = 'cliente_colaboradores';
    public $timestamps = false;

    protected $fillable = ['cliente_id', 'usuario_id', 'asignado_por', 'activo', 'motivo'];

    protected function casts(): array
    {
        return ['activo' => 'boolean', 'asignado_en' => 'datetime'];
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }
}
