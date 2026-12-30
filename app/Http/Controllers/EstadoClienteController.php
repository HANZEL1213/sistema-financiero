<?php

namespace App\Http\Controllers;

use App\Http\Requests\EstadoClienteRequest;
use App\Models\EstadoCliente;
use Illuminate\Support\Facades\DB;

/**
 * Configuración → Estados internos del cliente: crear y editar.
 * No se borran: se desactivan desde el mismo formulario (campo "Activo").
 * Los reservados solo permiten cambiar color y descripción (lo valida EstadoClienteRequest).
 * El listado lo arma ConfiguracionController@index.
 */
class EstadoClienteController extends Controller
{
    public function store(EstadoClienteRequest $request)
    {
        DB::transaction(fn () => EstadoCliente::create($request->validated()));

        return $this->volver('Estado creado');
    }

    public function update(EstadoClienteRequest $request, EstadoCliente $estado)
    {
        DB::transaction(fn () => $estado->update($request->validated()));

        return $this->volver('Estado actualizado');
    }

    /** Vuelve a Configuración con la pestaña de estados abierta y el aviso de éxito. */
    private function volver(string $mensaje)
    {
        return redirect()->to(route('configuracion.index') . '#estados')->with('exito', $mensaje);
    }
}
