<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Niveles del buró según el puntaje SUGEF (tabla `buro_rangos`). */
class BuroRango extends Model
{
    protected $table = 'buro_rangos';
    public $timestamps = false;

    protected $fillable = ['nivel', 'nombre', 'puntaje_max', 'color'];

    protected function casts(): array
    {
        return ['puntaje_max' => 'decimal:2'];
    }
}
