<?php

namespace App\Http\Controllers;

use App\Http\Requests\BancoDocumentoRequest;
use App\Models\Archivo;
use App\Models\Banco;
use App\Models\BancoDocumento;
use Illuminate\Support\Facades\DB;

/**
 * Documentos base de un banco: subir, descargar y eliminar.
 * Los archivos se guardan en storage/app/private/bancos/{id del banco}/, fuera de public/.
 */
class BancoDocumentoController extends Controller
{
    public function store(BancoDocumentoRequest $request, Banco $banco)
    {
        Archivo::guardar($request->file('archivo'), "bancos/{$banco->id}", function (Archivo $archivo) use ($request, $banco) {
            BancoDocumento::create([
                'banco_id'   => $banco->id,
                'archivo_id' => $archivo->id,
                'nombre'     => $request->validated('nombre'),
                'creado_por' => auth()->id(),
            ]);
        });

        return $this->volver($banco, 'Documento agregado');
    }

    /** Descarga. Pasa por aquí para que siempre se revise la sesión. */
    public function show(Banco $banco, BancoDocumento $documento)
    {
        return $documento->archivo->descargar($documento->nombre);
    }

    /** Borra todo: el documento, el registro del archivo y el archivo del disco. */
    public function destroy(Banco $banco, BancoDocumento $documento)
    {
        DB::transaction(function () use ($documento) {
            $archivo = $documento->archivo;
            $documento->delete();
            $archivo->borrarTodo();
        });

        return $this->volver($banco, 'Documento eliminado');
    }

    /** Regresa a la pantalla de bancos con el panel de ese banco abierto. */
    private function volver(Banco $banco, string $mensaje)
    {
        return redirect()->route('bancos.index')->with(['exito' => $mensaje, 'banco_abierto' => $banco->id]);
    }
}
