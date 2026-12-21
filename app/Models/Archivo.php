<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Un archivo físico (tabla `archivos`). Los bytes viven en storage/app/private,
 * NUNCA en una carpeta pública. Para descargarlo se pasa siempre por una ruta
 * del sistema que revise sesión y permiso.
 */
class Archivo extends Model
{
    protected $table = 'archivos';
    public $timestamps = false;

    protected $fillable = [
        'clave_almacenamiento', 'nombre_original', 'extension', 'tipo_mime',
        'tamano_bytes', 'estado', 'subido_por',
    ];

    protected function casts(): array
    {
        return ['tamano_bytes' => 'integer', 'subido_en' => 'datetime'];
    }
}
