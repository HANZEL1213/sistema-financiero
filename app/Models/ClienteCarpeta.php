<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Carpeta de documentos de un cliente (tabla `cliente_carpetas`). Puede ligarse a un banco; sin subcarpetas. */
class ClienteCarpeta extends Model
{
    protected $table = 'cliente_carpetas';

    const CREATED_AT = 'creado_en';
    const UPDATED_AT = 'actualizado_en';

    protected $fillable = ['cliente_id', 'nombre', 'banco_id', 'creado_por'];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function banco()
    {
        return $this->belongsTo(Banco::class, 'banco_id');
    }

    public function documentos()
    {
        return $this->hasMany(ClienteDocumento::class, 'carpeta_id');
    }
}
