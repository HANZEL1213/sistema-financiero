<?php

namespace App\Http\Controllers;

use App\Http\Requests\BancoRequest;
use App\Models\Banco;
use Illuminate\Support\Facades\DB;

/**
 * Bancos y cooperativas: listar, crear, editar y desactivar.
 * No se borran: pueden tener préstamos o carpetas asociados.
 *
 * Cada cambio va en una transacción para que el dato y su nota en la bitácora
 * se guarden juntos.
 */
class BancoController extends Controller
{
    public function index()
    {
        return view('modulos.bancos.index', [
            'bancos' => Banco::with('documentos')->withCount(['documentos', 'carpetas'])->orderBy('nombre')->get(),
        ]);
    }

    public function store(BancoRequest $request)
    {
        DB::transaction(fn () => Banco::create($request->validated()));

        return redirect()->route('bancos.index')->with('exito', 'Banco creado');
    }

    public function update(BancoRequest $request, Banco $banco)
    {
        DB::transaction(fn () => $banco->update($request->validated()));

        return redirect()->route('bancos.index')->with('exito', 'Banco actualizado');
    }

    public function destroy(Banco $banco)
    {
        DB::transaction(fn () => $banco->update(['activo' => false]));

        return redirect()->route('bancos.index')->with('exito', 'Banco desactivado');
    }
}
