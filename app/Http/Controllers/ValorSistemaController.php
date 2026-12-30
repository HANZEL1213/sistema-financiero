<?php

namespace App\Http\Controllers;

use App\Http\Requests\ValorSistemaRequest;
use App\Models\Configuracion;
use Illuminate\Support\Facades\DB;

/**
 * Configuración → Valores del sistema (tabla configuracion): solo editar.
 * No se crean ni se borran claves porque cada una la usa el código
 * (pendientes en la base, bloqueo del login, meta del dashboard).
 * El listado lo arma ConfiguracionController@index; la bitácora la anota AuditoriaObserver.
 */
class ValorSistemaController extends Controller
{
    public function update(ValorSistemaRequest $request, Configuracion $valor)
    {
        DB::transaction(fn () => $valor->update([
            'valor'           => (string) $request->validated('valor'),
            'actualizado_por' => auth()->id(),
        ]));

        return redirect()->to(route('configuracion.index') . '#valores')->with('exito', 'Valor actualizado');
    }
}
