<?php

namespace App\Http\Controllers;

use App\Http\Requests\EtapaPrestamoRequest;
use App\Models\EtapaPrestamo;
use Illuminate\Support\Facades\DB;

/**
 * Configuración → Etapas del préstamo: crear y editar.
 * Las etapas no se borran: se desactivan desde el mismo formulario (campo "Activa"),
 * así los préstamos que la tienen la conservan como etapa obsoleta.
 * El listado lo arma ConfiguracionController@index.
 */
class EtapaPrestamoController extends Controller
{
    public function store(EtapaPrestamoRequest $request)
    {
        DB::transaction(fn () => EtapaPrestamo::create($request->validated()));

        return $this->volver('Etapa creada');
    }

    public function update(EtapaPrestamoRequest $request, EtapaPrestamo $etapa)
    {
        DB::transaction(fn () => $etapa->update($request->validated()));

        return $this->volver('Etapa actualizada');
    }

    /** Vuelve a Configuración con la pestaña de etapas abierta y el aviso de éxito. */
    private function volver(string $mensaje)
    {
        return redirect()->to(route('configuracion.index') . '#etapas-prestamo')->with('exito', $mensaje);
    }
}
