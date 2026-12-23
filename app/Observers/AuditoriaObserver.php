<?php

namespace App\Observers;

use App\Models\Bitacora;
use Illuminate\Database\Eloquent\Model;

/**
 * Anota en la bitácora cada creación, cambio o eliminación de los modelos importantes
 * (RNF-005): quién, cuándo, y el valor anterior y nuevo. Se activa en AppServiceProvider.
 *
 * La nota es un INSERT aparte del cambio. Para que ambos se guarden o se deshagan juntos,
 * el código que cambia datos importantes debe envolverlos en DB::transaction(...).
 */
class AuditoriaObserver
{
    /** Datos que nunca deben quedar escritos en la bitácora. */
    private const SECRETOS = ['password_hash', 'token_hash'];

    /** Cambios que son ruido y no vale la pena anotar (ej. al iniciar sesión se actualiza ultimo_acceso). */
    private const RUIDO = ['ultimo_acceso', 'intentos_fallidos', 'bloqueado_hasta', 'actualizado_en', 'version'];

    public function created(Model $modelo): void
    {
        $this->anotar('crear', $modelo, null, $modelo->getAttributes());
    }

    public function updated(Model $modelo): void
    {
        $nuevo = $modelo->getChanges();

        // Si solo cambió "ruido", no se anota.
        if (array_diff(array_keys($nuevo), self::RUIDO) === []) {
            return;
        }

        $anterior = array_intersect_key($modelo->getRawOriginal(), $nuevo);
        $this->anotar('editar', $modelo, $anterior, $nuevo);
    }

    public function deleted(Model $modelo): void
    {
        $this->anotar('eliminar', $modelo, $modelo->getAttributes(), null);
    }

    private function anotar(string $accion, Model $modelo, ?array $anterior, ?array $nuevo): void
    {
        Bitacora::registrar(
            accion: $accion,
            entidad: $modelo->getTable(),
            entidadId: $modelo->getKey(),
            anterior: $this->limpiar($anterior),
            nuevo: $this->limpiar($nuevo),
        );
    }

    private function limpiar(?array $datos): ?array
    {
        return $datos === null ? null : array_diff_key($datos, array_flip(self::SECRETOS));
    }
}
