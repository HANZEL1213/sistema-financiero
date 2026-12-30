<?php

namespace App\Http\Controllers;

use App\Http\Requests\BancoRequest;
use App\Models\Banco;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Bancos y cooperativas: listar, crear, editar, desactivar y eliminar.
 * Solo se elimina el que no tiene préstamos, carpetas ni machotes.
 *
 * Cada cambio va en una transacción para que el dato y su nota en la bitácora
 * se guarden juntos.
 */
class BancoController extends Controller
{
    public function index()
    {
        return view('modulos.bancos.index', [
            'bancos' => Banco::with('documentos')->withCount(['documentos', ...Banco::USOS])->orderBy('nombre')->get(),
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

    /** Borra el banco, sus documentos base y los archivos. No se puede deshacer. */
    public function eliminar(Banco $banco)
    {
        // Se revisa aquí aunque la vista oculte el botón: pudo empezar a usarse mientras tanto.
        if ($banco->loadCount(Banco::USOS)->enUso()) {
            return redirect()->route('bancos.index')
                ->with('error', 'Este banco ya se usa en préstamos, carpetas o machotes. Puedes desactivarlo.');
        }

        $rutas = DB::transaction(function () use ($banco) {
            $rutas = [];

            foreach ($banco->documentos()->with('archivo')->get() as $documento) {
                $rutas[] = $documento->archivo->clave_almacenamiento;
                $documento->delete();
                $documento->archivo->delete();
            }

            $banco->delete();

            return $rutas;
        });

        // Los archivos se borran cuando la base ya confirmó, para no perderlos si algo falla.
        Storage::disk('local')->delete($rutas);

        return redirect()->route('bancos.index')->with('exito', 'Banco eliminado');
    }
}
