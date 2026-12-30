<?php

namespace App\Models\Scopes;

use App\Models\Cliente;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

/**
 * Filtro que se aplica solo a TODAS las consultas de Cliente.
 * Oculta a los clientes que todavía no están aprobados ("Por revisar" y
 * "Corrección pedida", que viven en la bandeja de Solicitudes) y a los desactivados.
 */
class ClienteVisibleScope implements Scope
{
    public function apply(Builder $consulta, Model $modelo): void
    {
        $consulta
            ->whereIn($modelo->getTable() . '.registro', [Cliente::APROBADO, Cliente::RECHAZADO])
            ->where($modelo->getTable() . '.activo', true);
    }
}
