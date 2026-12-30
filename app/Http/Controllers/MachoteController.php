<?php

namespace App\Http\Controllers;

use App\Http\Requests\MachoteRequest;
use App\Models\Archivo;
use App\Models\Banco;
use App\Models\Machote;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Machotes: listar, crear, descargar, editar y eliminar.
 * Los archivos se guardan en storage/app/private/machotes/, fuera de public/.
 */
class MachoteController extends Controller
{
    public function index()
    {
        $machotes = Machote::with(['banco', 'archivo'])->orderBy('nombre')->get();
        // Los activos, más los inactivos que algún machote todavía use.
        $bancos = Banco::where('activo', true)->orWhereHas('machotes')->orderBy('nombre')->get();

        return view('modulos.machotes.index', [
            'machotes' => $machotes,
            'totales' => [
                'conBanco' => $machotes->whereNotNull('banco_id')->count(),
                'sinBanco' => $machotes->whereNull('banco_id')->count(),
                'esteMes'  => $machotes->filter(fn (Machote $machote) => $machote->fecha->isCurrentMonth())->count(),
            ],
            'tipos' => $machotes->pluck('tipo')->unique()->sort()->values()->all(),
            'opcionesBanco' => $bancos->mapWithKeys(fn (Banco $banco) => [
                $banco->id => $banco->nombre . ($banco->activo ? '' : ' (inactivo)'),
            ])->all(),
            'nuevo' => ['titulo' => 'Nuevo machote', 'url' => route('machotes.store')],
            'formularioConError' => $this->formularioConError($machotes),
        ]);
    }
    public function store(MachoteRequest $request)
    {
        Archivo::guardar($request->file('archivo'), 'machotes', function (Archivo $archivo) use ($request) {
            Machote::create([
                'nombre'     => $request->validated('nombre'),
                'banco_id'   => $request->validated('banco_id'),
                'archivo_id' => $archivo->id,
                'creado_por' => auth()->id(),
            ]);
        });

        return $this->volver('Machote creado');
    }

    /** Descarga. Pasa por aquí para que siempre se revise la sesión. */
    public function show(Machote $machote)
    {
        return $machote->archivo->descargar($machote->nombre);
    }

    /** Si llega un archivo nuevo, reemplaza al anterior y el anterior se borra. */
    public function update(MachoteRequest $request, Machote $machote)
    {
        $datos = [
            'nombre'   => $request->validated('nombre'),
            'banco_id' => $request->validated('banco_id'),
        ];

        if (! $request->hasFile('archivo')) {
            DB::transaction(fn () => $machote->update($datos));
        } else {
            Archivo::guardar($request->file('archivo'), 'machotes', function (Archivo $archivo) use ($machote, $datos) {
                $anterior = $machote->archivo;
                $machote->update($datos + ['archivo_id' => $archivo->id]);
                $anterior->borrarTodo();
            });
        }

        return $this->volver('Machote actualizado');
    }

    public function destroy(Machote $machote)
    {
        DB::transaction(function () use ($machote) {
            $archivo = $machote->archivo;
            $machote->delete();
            $archivo->borrarTodo();
        });

        return $this->volver('Machote eliminado');
    }

    private function volver(string $mensaje)
    {
        return redirect()->route('machotes.index')->with('exito', $mensaje);
    }

    /* ---------- Preparación de datos para la vista ---------- */

    /** Si falló la validación: lo escrito, para volver a abrir el formulario. */
    private function formularioConError(Collection $machotes): ?array
    {
        $errores = session('errors')?->getBag('default');

        if (! $errores?->any()) {
            return null;
        }

        $editado = $machotes->firstWhere('id', (int) old('machote_id'));

        return [
            'titulo'     => $editado ? 'Editar machote' : 'Nuevo machote',
            'url'        => $editado ? route('machotes.update', $editado) : route('machotes.store'),
            'metodo'     => $editado ? 'PUT' : 'POST',
            'machote_id' => $editado?->id,
            'nombre'     => old('nombre'),
            'banco_id'   => old('banco_id'),
            'archivo'    => $editado?->archivo->nombre_original,
            'errores'    => $errores->all(),
        ];
    }
}
