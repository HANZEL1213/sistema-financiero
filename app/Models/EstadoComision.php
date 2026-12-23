<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Estados de una comisión (tabla `estados_comision`): Pendiente, Pagado... */
class EstadoComision extends Model
{
    protected $table = 'estados_comision';
    public $timestamps = false;

    protected $fillable = ['nombre', 'descripcion', 'orden', 'activo'];

    protected function casts(): array
    {
        return ['activo' => 'boolean'];
    }
}
