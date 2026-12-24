<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Persona externa que recomienda clientes (tabla `referidores_externos`). No inicia sesión. */
class ReferidorExterno extends Model
{
    protected $table = 'referidores_externos';

    const CREATED_AT = 'creado_en';
    const UPDATED_AT = null;

    protected $fillable = ['nombre', 'apellidos', 'telefono', 'correo', 'cedula', 'cliente_id', 'activo', 'creado_por'];

    protected function casts(): array
    {
        return ['activo' => 'boolean'];
    }

    public function nombreCompleto(): string
    {
        return trim($this->nombre . ' ' . $this->apellidos);
    }
}
