<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Plantillas de documentos que comparten los bancos (tabla `machotes`). El banco es opcional. */
class Machote extends Model
{
    protected $table = 'machotes';
    public $timestamps = false;

    protected $fillable = ['nombre', 'banco_id', 'archivo_id', 'creado_por'];

    protected function casts(): array
    {
        return ['fecha' => 'date'];
    }

    /** Tipo de archivo (PDF, DOCX…): sale de la extensión; la tabla no lo guarda. */
    public function getTipoAttribute(): string
    {
        return strtoupper($this->archivo->extension);
    }

    /** Valores con los que se llena el formulario de editar. */
    public function datosFormulario(): array
    {
        return [
            'machote_id' => $this->id,
            'nombre'     => $this->nombre,
            'banco_id'   => $this->banco_id,
            'archivo'    => $this->archivo->nombre_original,
        ];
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
