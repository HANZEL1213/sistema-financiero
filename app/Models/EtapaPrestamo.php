<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Etapas del préstamo (tabla `etapas_prestamo`). El sistema reconoce "Desembolsado" y "Finalizado" por su nombre. */
class EtapaPrestamo extends Model
{
    protected $table = 'etapas_prestamo';
    public $timestamps = false;

    protected $fillable = ['nombre', 'descripcion', 'orden', 'color', 'activa'];

    protected function casts(): array
    {
        return ['activa' => 'boolean'];
    }

    /** true si en esta etapa el préstamo ya se cerró (Desembolsado o Finalizado). */
    public function cierraPrestamo(): bool
    {
        return in_array(mb_strtolower($this->nombre), ['desembolsado', 'finalizado']);
    }
}
