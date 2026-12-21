<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Estados internos del cliente (tabla `estados_cliente`). Los ids 1 a 4 son reservados. */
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
