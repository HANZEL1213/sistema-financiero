<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Documento de la carpeta de un banco (tabla `banco_documentos`). No depende de ningún cliente. */
class BancoDocumento extends Model
{
    protected $table = 'banco_documentos';
    public $timestamps = false;

    protected $fillable = ['banco_id', 'archivo_id', 'nombre', 'creado_por'];

    protected function casts(): array
    {
        return ['fecha' => 'date'];
    }

    public function banco()
    {
        return $this->belongsTo(Banco::class, 'banco_id');
    }

    public function archivo()
    {
        return $this->belongsTo(Archivo::class, 'archivo_id');
    }
}
