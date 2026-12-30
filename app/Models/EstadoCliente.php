<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Clasificación que el asesor da al cliente (tabla `estados_cliente`). El id 1, "Sin definir", es reservado. */
class EstadoCliente extends Model
{
    protected $table = 'estados_cliente';
    public $timestamps = false;

    protected $fillable = ['nombre', 'descripcion', 'color', 'activo'];

    protected function casts(): array
    {
        return ['activo' => 'boolean', 'reservado' => 'boolean'];
    }
}
