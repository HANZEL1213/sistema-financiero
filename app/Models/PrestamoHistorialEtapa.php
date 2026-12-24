<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Cada cambio de etapa de un préstamo (tabla `prestamo_historial_etapas`).
 * Lo escribe la aplicación (no la base) al cambiar la etapa.
 */
class PrestamoHistorialEtapa extends Model
{
    protected $table = 'prestamo_historial_etapas';
    public $timestamps = false;

    protected $fillable = ['prestamo_id', 'etapa_anterior_id', 'etapa_nueva_id', 'usuario_id'];

    protected function casts(): array
    {
        return ['fecha' => 'datetime'];
    }

    public function prestamo()
    {
        return $this->belongsTo(Prestamo::class, 'prestamo_id');
    }

    public function etapaAnterior()
    {
        return $this->belongsTo(EtapaPrestamo::class, 'etapa_anterior_id');
    }

    public function etapaNueva()
    {
        return $this->belongsTo(EtapaPrestamo::class, 'etapa_nueva_id');
    }

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }
}
