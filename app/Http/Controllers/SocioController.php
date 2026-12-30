<?php

namespace App\Http\Controllers;

use App\Http\Requests\SocioRequest;
use App\Models\ClienteColaborador;
use App\Models\Comision;
use App\Models\Usuario;
use Illuminate\Support\Facades\DB;

/**
 * Socios: cuentas de la tabla usuarios con rol = 'socio'.
 * Crear, editar y desactivar (las cuentas no se borran: conservan clientes y comisiones).
 * La cuenta se crea con Usuario::crearCuenta(), que cifra la contraseña.
 * La bitácora la anota AuditoriaObserver (sin la contraseña).
 * El controlador prepara todo lo que la vista muestra; la vista solo dibuja.
 */
class SocioController extends Controller
{
    public function index()
    {
        // Clientes asignados vigentes y comisión acumulada (como socio) de cada uno
        $clientes = ClienteColaborador::where('activo', true)
            ->selectRaw('usuario_id, count(*) as total')->groupBy('usuario_id')->pluck('total', 'usuario_id');
        $comisiones = Comision::where('tipo', 'socio')->whereNotNull('beneficiario_usuario_id')
            ->selectRaw('beneficiario_usuario_id, sum(monto) as total')->groupBy('beneficiario_usuario_id')
            ->pluck('total', 'beneficiario_usuario_id');

        $socios = Usuario::where('rol', 'socio')
            ->orderByDesc('activo')->orderBy('nombre')->orderBy('apellidos')
            ->get()
            ->map(fn (Usuario $socio) => [
                'id'        => $socio->id,
                'nombre'    => $socio->nombreCompleto(),
                'nombres'   => $socio->nombre,
                'apellidos' => $socio->apellidos,
                'correo'    => $socio->correo,
                'cedula'    => $socio->cedula,
                'telefono'  => $socio->telefono,
                'activo'    => $socio->activo,
                'estado'    => $socio->activo ? 'Activa' : 'Inactiva',
                'clientes'  => (int) ($clientes[$socio->id] ?? 0),
                'comision'  => (float) ($comisiones[$socio->id] ?? 0),
                // Valores para llenar el modal "Editar"
                'formulario' => [
                    'titulo'    => 'Editar socio',
                    'url'       => route('socios.update', $socio->id),
                    'metodo'    => 'PUT',
                    'id'        => $socio->id,
                    'nombre'    => $socio->nombre,
                    'apellidos' => $socio->apellidos,
                    'correo'    => $socio->correo,
                    'cedula'    => $socio->cedula,
                    'telefono'  => $socio->telefono,
                    'activo'    => $socio->activo ? '1' : '0',
                    'nuevo'     => false,
                ],
            ]);

        return view('modulos.socios.index', [
            'socios'  => $socios->all(),
            'totales' => [
                'registrados' => $socios->count(),
                'activos'     => $socios->where('activo', true)->count(),
                'clientes'    => $socios->sum('clientes'),
                'comision'    => $socios->sum('comision'),
            ],
            'nuevo' => ['titulo' => 'Nuevo socio', 'url' => route('socios.store'), 'metodo' => 'POST', 'activo' => '1', 'nuevo' => true],
            'formularioConError' => $this->formularioConError(),
        ]);
    }

    public function store(SocioRequest $request)
    {
        DB::transaction(fn () => Usuario::crearCuenta($request->datosCuenta(), 'socio', $request->validated('contrasena')));

        return redirect()->route('socios.index')->with('exito', 'Socio creado');
    }

    public function update(SocioRequest $request, Usuario $socio)
    {
        abort_unless($socio->esSocio(), 404);

        DB::transaction(fn () => $socio->update($request->datosCuenta()));

        return redirect()->route('socios.index')->with('exito', 'Socio actualizado');
    }

    /* ---------- Preparación de datos para la vista ---------- */

    /** Si falló la validación: lo escrito (nunca la contraseña), para volver a abrir el formulario. */
    private function formularioConError(): ?array
    {
        if (! session('errors')?->getBag('default')->any()) {
            return null;
        }

        $editando = old('_method') === 'PUT';

        return [
            'titulo'    => $editando ? 'Editar socio' : 'Nuevo socio',
            'url'       => $editando ? route('socios.update', (int) old('socio_id')) : route('socios.store'),
            'metodo'    => old('_method', 'POST'),
            'id'        => old('socio_id'),
            'nombre'    => old('nombre'),
            'apellidos' => old('apellidos'),
            'correo'    => old('correo'),
            'cedula'    => old('cedula'),
            'telefono'  => old('telefono'),
            'activo'    => old('activo', '1'),
            'nuevo'     => ! $editando,
        ];
    }
}
