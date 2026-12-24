<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Documento dentro de una carpeta de cliente (tabla `cliente_documentos`). El archivo real está en `archivos`. */
class ClienteDocumento extends Model
{
    protected $table = 'cliente_documentos';
    public $timestamps = false;

    protected $fillable = ['carpeta_id', 'archivo_id', 'nombre', 'tipo', 'creado_por'];

    protected function casts(): array
    {
        return ['fecha' => 'date'];
    }

    public function carpeta()
    {
        return $this->belongsTo(ClienteCarpeta::class, 'carpeta_id');
    }

    public function archivo()
    {
        return $this->belongsTo(Archivo::class, 'archivo_id');
    }
}
