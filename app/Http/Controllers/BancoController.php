<?php

namespace App\Http\Controllers;

use App\Http\Requests\BancoRequest;
use App\Models\Banco;
use Illuminate\Database\Eloquent\Collection;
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
        $bancos = Banco::with('documentos')->withCount(['documentos', ...Banco::USOS])->orderBy('nombre')->get();
        $activos = $bancos->where('activo', true);
        $documentoConError = $this->documentoConError($bancos);

        return view('modulos.bancos.index', [
            'bancos' => $bancos,
            'totales' => [
                'registrados'   => $bancos->count(),
                'activos'       => $activos->count(),
                'sinDocumentos' => $activos->where('documentos_count', 0)->count(),
                'documentos'    => $bancos->sum('documentos_count'),
            ],
            'nuevo' => ['titulo' => 'Nuevo banco', 'url' => route('bancos.store')],
            // Panel abierto: el del documento que se acaba de subir, eliminar o que dio error.
            'bancoAbierto' => session('banco_abierto') ?? $documentoConError['banco_id'] ?? null,
            'formularioConError' => $this->formularioConError(),
            'documentoConError' => $documentoConError,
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

    /* ---------- Preparación de datos para la vista ---------- */

    /** Si falló la validación del banco: lo escrito, para volver a abrir el formulario. */
    private function formularioConError(): ?array
    {
        if (! session('errors')?->getBag('default')->any()) {
            return null;
        }

        $editando = old('_method') === 'PUT';

        return [
            'titulo'   => $editando ? 'Editar banco' : 'Nuevo banco',
            'url'      => $editando ? route('bancos.update', (int) old('banco_id')) : route('bancos.store'),
            'banco_id' => old('banco_id'),
            'metodo'   => old('_method', 'POST'),
            'nombre'   => old('nombre'),
            'siglas'   => old('siglas'),
            'tipo'     => old('tipo'),
            'activo'   => old('activo'),
        ];
    }

    /** Lo mismo para el formulario de documentos, que guarda sus errores aparte. */
    private function documentoConError(Collection $bancos): ?array
    {
        $errores = session('errors')?->getBag('documento');
        $banco = $errores?->any() ? $bancos->firstWhere('id', (int) old('documento_banco_id')) : null;

        return $banco
            ? $banco->datosDocumento() + [
                'url'     => route('bancos.documentos.store', $banco),
                'nombre'  => old('nombre'),
                'errores' => $errores->all(),
            ]
            : null;
    }
}
