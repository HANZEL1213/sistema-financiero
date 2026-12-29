<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Bancos y cooperativas (tabla `bancos`). Con historial no se borran: se desactivan. */
class Banco extends Model
{
    protected $table = 'bancos';

    const CREATED_AT = 'creado_en';
    const UPDATED_AT = 'actualizado_en';

    protected $fillable = ['nombre', 'siglas', 'tipo', 'activo'];

    protected function casts(): array
    {
        return ['activo' => 'boolean'];
    }

    public function documentos()
    {
        return $this->hasMany(BancoDocumento::class, 'banco_id');
    }

    /** Carpetas de clientes abiertas para este banco. */
    public function carpetas()
    {
        return $this->hasMany(ClienteCarpeta::class, 'banco_id');
    }

    public function machotes()
    {
        return $this->hasMany(Machote::class, 'banco_id');
    }

    public function prestamos()
    {
        return $this->hasMany(Prestamo::class, 'banco_id');
    }
}
