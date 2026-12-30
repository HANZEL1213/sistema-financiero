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
            ])
            ->all();

        return view('modulos.socios.index', ['socios' => $socios]);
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
}
