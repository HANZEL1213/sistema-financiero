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

    public function banco()
    {
        return $this->belongsTo(Banco::class, 'banco_id');
    }

    public function archivo()
    {
        return $this->belongsTo(Archivo::class, 'archivo_id');
    }
}
