<?php

namespace App\Http\Controllers;

use App\Http\Requests\BancoDocumentoRequest;
use App\Models\Archivo;
use App\Models\Banco;
use App\Models\BancoDocumento;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Documentos base de un banco: subir, descargar y eliminar.
 * Los archivos se guardan en storage/app/private/bancos/{id del banco}/, fuera de public/.
 */
class BancoDocumentoController extends Controller
{
    public function store(BancoDocumentoRequest $request, Banco $banco)
    {
        $archivo = $request->file('archivo');
        $extension = strtolower($archivo->getClientOriginalExtension());

        // En disco lleva un nombre aleatorio; el nombre original solo se guarda como dato.
        $ruta = $archivo->storeAs("bancos/{$banco->id}", Str::uuid() . ".{$extension}", 'local');
        abort_if($ruta === false, 500, 'No se pudo guardar el archivo.');

        try {
            DB::transaction(function () use ($request, $banco, $archivo, $extension, $ruta) {
                $registro = Archivo::create([
                    'clave_almacenamiento' => $ruta,
                    'nombre_original'      => $archivo->getClientOriginalName(),
                    'extension'            => $extension,
                    'tipo_mime'            => $archivo->getMimeType(),
                    'tamano_bytes'         => $archivo->getSize(),
                    'subido_por'           => auth()->id(),
                ]);

                BancoDocumento::create([
                    'banco_id'   => $banco->id,
                    'archivo_id' => $registro->id,
                    'nombre'     => $request->validated('nombre'),
                    'creado_por' => auth()->id(),
                ]);
            });
        } catch (\Throwable $error) {
            // Si la base falla, no debe quedar un archivo suelto en el disco.
            Storage::disk('local')->delete($ruta);
            throw $error;
        }

        return $this->volver($banco, 'Documento agregado');
    }

    /** Descarga. Pasa por aquí para que siempre se revise la sesión. */
    public function show(Banco $banco, BancoDocumento $documento)
    {
        $archivo = $documento->archivo;
        abort_unless(Storage::disk('local')->exists($archivo->clave_almacenamiento), 404);

        $nombre = str_replace(['/', '\\'], '-', $documento->nombre) . '.' . $archivo->extension;

        return Storage::disk('local')->download($archivo->clave_almacenamiento, $nombre, [
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /** Borra todo: el documento, el registro del archivo y el archivo del disco. No se puede deshacer. */
    public function destroy(Banco $banco, BancoDocumento $documento)
    {
        DB::transaction(function () use ($documento) {
            $archivo = $documento->archivo;

            $documento->delete();
            $archivo->delete();

            // Va de último: si el disco falla, la base se deshace y el documento sigue ahí.
            if (! Storage::disk('local')->delete($archivo->clave_almacenamiento)) {
                throw new \RuntimeException('No se pudo borrar el archivo del disco.');
            }
        });

        return $this->volver($banco, 'Documento eliminado');
    }

    /** Regresa a la pantalla de bancos con el panel de ese banco abierto. */
    private function volver(Banco $banco, string $mensaje)
    {
        return redirect()->route('bancos.index')->with(['exito' => $mensaje, 'banco_abierto' => $banco->id]);
    }
}
